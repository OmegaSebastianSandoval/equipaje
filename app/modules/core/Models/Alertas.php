<?php

/**
 * Modelo del modulo Core que envia la alerta de salida proxima a la aerolinea
 * cuando un vuelo tiene maletas sin reclamar. Se envia una sola vez por vuelo, destino (normal/over) y aerolinea.
 * Corre solo desde el cron (no depende de la sesion).
 */
class Core_Model_Alertas
{
  protected $_conn;
  protected $_view;

  public function __construct($view)
  {
    $this->_conn = App::getDbConnection();
    $this->_view = $view;
  }

  /**
   * Cada aerolinea tiene su propia configuracion (activa y minutos); sin minutos propios usa el valor global.
   * @return integer cantidad de alertas enviadas
   */
  public function procesar()
  {
    $info = (new Administracion_Model_DbTable_Informacion())->getById(1);
    $aerolineasModel = new Administracion_Model_DbTable_Aerolineas();
    $minutosPorAerolinea = $aerolineasModel->minutosAlerta($info->info_pagina_alerta_minutos ?? 60);
    // Ventana de busqueda: la aerolinea activa con mas minutos
    $maximo = count($minutosPorAerolinea) > 0 ? max($minutosPorAerolinea) : 0;
    if ($maximo <= 0) {
      return 0;
    }
    $now = date('Y-m-d H:i:s');
    $hasta = date('Y-m-d H:i:s', strtotime("+$maximo minutes"));
    $vuelos = $this->_conn->query("SELECT * FROM vuelos
      WHERE COALESCE(vuelo_actual, vuelo_schedule) BETWEEN '$now' AND '$hasta'
      AND (vuelo_status IS NULL OR vuelo_status NOT IN (" . Core_Model_Vuelos::STATUS_CERRADOS . "))")->fetchAsObject();

    $alertasModel = new Administracion_Model_DbTable_Alertasvuelo();
    $enviadas = 0;
    foreach ($vuelos as $vuelo) {
      $maletas = $this->_conn->query("SELECT * FROM maletas WHERE maleta_vuelo_id = '" . (int) $vuelo->vuelo_id . "' AND maleta_estado = '' ORDER BY maleta_fingreso, maleta_hingreso")->fetchAsObject();
      if (count($maletas) == 0) {
        continue;
      }
      $segundosRestantes = strtotime(Core_Model_Vuelos::salida($vuelo)) - time();
      // Aerolinea efectiva (la de conexion si la maleta es de conexion) y destino (normal/over)
      $grupos = [];
      foreach ($maletas as $maleta) {
        $codigo = Core_Model_Vuelos::aerolineaEfectiva($maleta);
        $grupos[$codigo][$maleta->maleta_over_tipo ? 'over' : 'normal'][] = $maleta;
      }
      foreach ($grupos as $codigo => $porDestino) {
        $minutos = $minutosPorAerolinea[$codigo] ?? 0;
        if ($minutos <= 0 || $segundosRestantes > $minutos * 60) {
          continue;
        }
        $aerolinea = $aerolineasModel->getList("aerolinea_codigo = '" . mysqli_real_escape_string($this->_conn->getConnection(), $codigo) . "'", "")[0] ?? null;
        if (!$aerolinea) {
          continue;
        }
        foreach ($porDestino as $destino => $lista) {
          $codigos = implode(',', array_map(function ($m) {
            return $m->maleta_codigo;
          }, $lista));
          $alertaId = $alertasModel->reservar($vuelo->vuelo_id, $destino, $codigo, $codigos);
          if (!$alertaId) {
            continue;
          }
          $resultado = $this->enviar($aerolinea, $vuelo, $lista, $destino == 'over');
          $alertasModel->editField($alertaId, 'alerta_resultado', mysqli_real_escape_string($this->_conn->getConnection(), substr($resultado, 0, 255)));
          $enviadas++;
        }
      }
    }
    return $enviadas;
  }

  /**
   * Envia el correo (y el WhatsApp si existe plantilla) a la aerolinea.
   * @return string resumen del envio
   */
  private function enviar($aerolinea, $vuelo, $lista, $esOver)
  {
    $mailModel = new Core_Model_Sendingemail($this->_view);
    $mail = $mailModel->notificarAlertaVuelo($aerolinea, $vuelo, $lista, $esOver);
    $resultado = $aerolinea->aerolinea_codigo . ': correo ' . ($mail == 1 ? 'ok' : 'error');

    $dorabot = new Core_Model_Dorabot();
    $telefonos = explode(",", $esOver ? $aerolinea->aerolinea_telefono_over : $aerolinea->aerolinea_telefono);
    $porTipo = [];
    foreach ($lista as $maleta) {
      $porTipo[$esOver ? $maleta->maleta_over_tipo : ''][] = $maleta->maleta_codigo;
    }
    foreach ($porTipo as $overTipo => $codigos) {
      foreach ($telefonos as $telefono) {
        $dorabot->notificar($telefono, 'alerta', $aerolinea->aerolinea_nombre, implode(', ', $codigos), $overTipo, [
          'vuelo' => Core_Model_Vuelos::numero($vuelo),
          'salida' => date('H:i', strtotime(Core_Model_Vuelos::salida($vuelo))),
        ]);
      }
    }
    return $resultado;
  }
}
