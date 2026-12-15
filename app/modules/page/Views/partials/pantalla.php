<?php

/**
 * Pantalla publica de maletas no reclamadas (normal y over). Las filas, los contadores y el reloj los pone main.js.
 * $parameter: 'tbody' (id que usa main.js para saber que lista consultar), 'titulo' y 'over' (1, 2, 3 o '' si es normal)
 */
$over = $parameter['over'];
?>
<style>
  body {
    margin: 0;
    background-color: #f1f2f4;
    overflow: hidden;
  }

  header,
  footer {
    display: none;
  }
</style>
<div class="pantalla">
  <div class="pantalla-barra">
    <div class="pantalla-conexion" id="pantallaConexion">
      <span class="punto"></span>
      <strong id="pantallaConexionEstado">Conectando</strong>
      <span id="pantallaActualizado"></span>
    </div>
    <img class="pantalla-logo" src="/skins/administracion/images/dorado-logo.png" alt="El Dorado">
    <div class="pantalla-reloj">
      <span id="pantallaFecha"></span>
      <strong id="pantallaHora"></strong>
    </div>
  </div>
  <div class="pantalla-titulo">
    <?php if ($over != '') { ?>
      <span class="pantalla-tipo">TIPO <?= $over ?></span>
    <?php } ?>
    <span><?= $parameter['titulo'] ?></span>
    <div class="pantalla-contadores">
      <span class="contador contador-urgente"><span class="punto"></span><span id="contadorUrgentes">0 urgentes</span></span>
      <span class="contador contador-proximo"><span class="punto"></span><span id="contadorProximos">0 próximos</span></span>
      <span class="contador"><span id="contadorEspera">0 en espera</span></span>
    </div>
  </div>
  <table class="table tabla-pantalla">
    <!-- Anchos fijos para que las columnas no se muevan al cambiar de pagina -->
    <colgroup>
      <col style="width: 11%">
      <col style="width: 10%">
      <col style="width: 9%">
      <col style="width: 8%">
      <col style="width: 18%">
      <col style="width: 10%">
      <col style="width: 10%">
      <col style="width: 10%">
      <col style="width: 9%">
      <?php if ($over != '') { ?>
        <col style="width: 5%">
      <?php } ?>
    </colgroup>
    <thead>
      <tr>
        <th scope="col">Código</th>
        <th scope="col">Aerolínea</th>
        <th scope="col">Vuelo</th>
        <th scope="col">Salida</th>
        <th scope="col">Tiempo restante</th>
        <th scope="col">Estado</th>
        <th scope="col">Tiempo de espera</th>
        <th scope="col">Fecha de ingreso</th>
        <th scope="col">Hora de ingreso</th>
        <?php if ($over != '') { ?>
          <th scope="col">Over</th>
        <?php } ?>
      </tr>
    </thead>
    <tbody id="<?= $parameter['tbody'] ?>"></tbody>
  </table>
</div>
