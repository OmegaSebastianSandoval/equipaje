<h1 class="titulo-principal"><i class="fas fa-cogs"></i> <?php echo $this->titlesection; ?></h1>
<div class="container-fluid">
  <style>
    #toggle-filtros-maletas .fa-chevron-down {
      transition: transform .2s ease;
    }

    #toggle-filtros-maletas[aria-expanded="true"] .fa-chevron-down {
      transform: rotate(180deg);
    }

    .paginacion-maletas {
      flex-wrap: wrap;
      row-gap: 4px;
    }

    .paginacion-maletas .pag-solo-movil {
      display: none;
    }

    @media (max-width: 575.98px) {

      .paginacion-maletas .pag-lejos,
      .paginacion-maletas .pag-solo-escritorio,
      .paginacion-maletas .pag-texto {
        display: none;
      }

      .paginacion-maletas .pag-solo-movil {
        display: list-item;
      }

      .paginacion-maletas .page-link {
        padding: .3rem .6rem;
        font-size: .85rem;
        min-width: 2rem;
        text-align: center;
      }
    }
  </style>
  <button id="toggle-filtros-maletas"
    class="btn btn-azul w-100 d-lg-none mt-4 mb-3 d-flex align-items-center justify-content-between py-2 px-3"
    type="button" data-bs-toggle="collapse" data-bs-target="#filtros-maletas" aria-expanded="false"
    aria-controls="filtros-maletas">
    <span><i class="fas fa-filter"></i> Filtros</span>
    <span><small class="mr-2 me-2">Mostrar / ocultar</small><i class="fas fa-chevron-down"></i></span>
  </button>
  <form action="<?php echo $this->route; ?>" method="post">
    <div id="filtros-maletas" class="content-dashboard collapse d-lg-block">
      <div class="row">
        <div class="col-12 col-sm-6 col-lg-3 mb-2">
          <label>Codigo</label>
          <label class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text input-icono fondo-azul "><i class="fas fa-pencil-alt"></i></span>
            </div>
            <input type="text" class="form-control" name="maleta_codigo"
              value="<?php echo $this->getObjectVariable($this->filters, 'maleta_codigo') ?>"></input>
          </label>
        </div>
        <?php if (Session::getInstance()->get('kt_login_level') != '4') { ?>
          <div class="col-12 col-sm-6 col-lg-3 mb-2">
            <label>Aerolinea</label>
            <label class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text input-icono fondo-verde "><i class="far fa-list-alt"></i></span>
              </div>
              <select class="form-control" name="maleta_aerolinea">
                <option value="">Todas</option>
                <?php foreach ($this->list_maleta_aerolinea as $key => $value): ?>
                  <option value="<?= $key; ?>" <?php if ($this->getObjectVariable($this->filters, 'maleta_aerolinea') == $key) {
                      echo "selected";
                    } ?>><?= $value; ?></option>
                <?php endforeach ?>
              </select>
            </label>
          </div>
        <?php } ?>
        <div class="col-12 col-sm-6 col-lg-3 mb-2">
          <label>Estado</label>
          <label class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text input-icono fondo-azul-claro "><i class="far fa-list-alt"></i></span>
            </div>
            <select class="form-control" name="maleta_estado">
              <option value="" selected disabled>Todas</option>
              <option value="2" <?php if ($this->getObjectVariable($this->filters, 'maleta_estado') == '2') {
                echo 'selected';
              } ?>>Sin Reclamar</option>
              <option value="1" <?php if ($this->getObjectVariable($this->filters, 'maleta_estado') == '1') {
                echo 'selected';
              } ?>>Reclamadas</option>
            </select>
          </label>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-2">
          <label>Fecha de ingreso</label>
          <label class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text input-icono fondo-morado "><i class="fas fa-pencil-alt"></i></span>
            </div>
            <input type="text" class="form-control" name="maleta_fingreso"
              value="<?php echo $this->getObjectVariable($this->filters, 'maleta_fingreso') ?>"
              data-provide="datepicker" data-date-format="yyyy-mm-dd" data-date-language="es"></input>
          </label>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-2">
          <label>Fecha salida</label>
          <label class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text input-icono fondo-verde-claro "><i class="fas fa-pencil-alt"></i></span>
            </div>
            <input type="text" class="form-control" name="maleta_fsalida"
              value="<?php echo $this->getObjectVariable($this->filters, 'maleta_fsalida') ?>" data-provide="datepicker"
              data-date-format="yyyy-mm-dd" data-date-language="es"></input>
          </label>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-2">
          <label>Hora ingreso</label>
          <label class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text input-icono fondo-rosado "><i class="fas fa-pencil-alt"></i></span>
            </div>
            <select name="maleta_hingreso" id="maleta_hingreso" class="form-control">
              <option value="" selected disabled>Seleccione...</option>
              <?php for ($i = 0; $i <= 23; $i++) { ?>
                <?php
                $zero = '';
                if ($i < 10) {
                  $zero = '0';
                }
                ?>
                <option value="<?= $zero . $i; ?>:" <?php if ($this->getObjectVariable($this->filters, 'maleta_hingreso') == $zero . $i . ':') {
                      echo 'selected';
                    } ?>><?= $zero . $i; ?></option>
              <?php } ?>
            </select>
          </label>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-2">
          <label>Hora salida</label>
          <label class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text input-icono fondo-cafe "><i class="fas fa-pencil-alt"></i></span>
            </div>
            <select name="maleta_hsalida" id="maleta_hsalida" class="form-control">
              <option value="" selected disabled>Seleccione...</option>
              <?php for ($i = 0; $i <= 23; $i++) { ?>
                <?php
                $zero = '';
                if ($i < 10) {
                  $zero = '0';
                }
                ?>
                <option value="<?= $zero . $i; ?>:" <?php if ($this->getObjectVariable($this->filters, 'maleta_hsalida') == $zero . $i) {
                      echo 'selected';
                    } ?>><?= $zero . $i; ?></option>
              <?php } ?>
            </select>
          </label>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-2">
          <label>Vuelo</label>
          <label class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text input-icono fondo-azul "><i class="fas fa-plane"></i></span>
            </div>
            <input type="text" class="form-control" name="maleta_vuelo_numero" placeholder="Ej: AV 8484"
              value="<?php echo $this->getObjectVariable($this->filters, 'maleta_vuelo_numero') ?>"></input>
          </label>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-2">
          <label>&nbsp;</label>
          <button type="submit" class="btn btn-block btn-azul"><i class="fas fa-filter"></i> Filtrar</button>
        </div>
        <div class="col-12 col-sm-6 col-lg-3 mb-2">
          <label>&nbsp;</label>
          <a class="btn btn-block btn-azul-claro " href="<?php echo $this->route; ?>?cleanfilter=1"> <i
              class="fas fa-eraser"></i> Limpiar Filtro</a>
        </div>
      </div>
    </div>
  </form>
  <?php
  // Paginacion (se muestra arriba y abajo de la tabla).
  // En escritorio: hasta 5 paginas a cada lado. En celular: primera, actual +-1 y ultima.
  $paginacion = '';
  if ($this->totalpages > 1) {
    $url = $this->route;
    $pag = (int) $this->page;
    $total = (int) $this->totalpages;
    $visibleEscritorio = function ($i) use ($pag, $total) {
      return $i == 1 || $i == $total || abs($i - $pag) <= 5;
    };
    $visibleMovil = function ($i) use ($pag, $total) {
      return $i == 1 || $i == $total || abs($i - $pag) <= 1;
    };
    $items = '';
    if ($pag != 1) {
      $items .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . ($pag - 1) . '" aria-label="Anterior">&laquo;<span class="pag-texto"> Anterior</span></a></li>';
    }
    $huecoEscritorio = false;
    $huecoMovil = false;
    for ($i = 1; $i <= $total; $i++) {
      $enEscritorio = $visibleEscritorio($i);
      $enMovil = $visibleMovil($i);
      // Puntos suspensivos, uno por hueco y por tamano de pantalla
      if (!$enEscritorio && !$huecoEscritorio) {
        $items .= '<li class="page-item disabled pag-solo-escritorio"><span class="page-link">...</span></li>';
      }
      if (!$enMovil && !$huecoMovil) {
        $items .= '<li class="page-item disabled pag-solo-movil"><span class="page-link">...</span></li>';
      }
      $huecoEscritorio = !$enEscritorio;
      $huecoMovil = !$enMovil;
      if (!$enEscritorio) {
        continue;
      }
      $clase = 'page-item' . ($enMovil ? '' : ' pag-lejos');
      if ($i == $pag) {
        $items .= '<li class="active ' . $clase . '"><a class="page-link" aria-current="page">' . $i . '</a></li>';
      } else {
        $items .= '<li class="' . $clase . '"><a class="page-link" href="' . $url . '?page=' . $i . '">' . $i . '</a></li>';
      }
    }
    if ($pag != $total) {
      $items .= '<li class="page-item"><a class="page-link" href="' . $url . '?page=' . ($pag + 1) . '" aria-label="Siguiente"><span class="pag-texto">Siguiente </span>&raquo;</a></li>';
    }
    $paginacion = '<div class="mt-4 mb-5"><nav aria-label="Paginación"><ul class="pagination paginacion-maletas justify-content-center">' . $items . '</ul></nav></div>';
  }
  echo $paginacion;
  ?>
  <div class="content-dashboard">
    <div class="franja-paginas">
      <div class="row">
        <div class="col-12 col-lg-4 order-2 order-lg-1 mb-2 mb-lg-0">
          <div class="titulo-registro">Se encontraron <?php echo $this->register_number; ?> Registros</div>
        </div>
        <div class="col-8 col-lg-3 order-3 order-lg-2 text-right">
          <div class="texto-paginas">Registros por pagina:</div>
        </div>
        <div class="col-4 col-lg-1 order-4 order-lg-3">
          <select class="form-control form-control-sm selectpagination">
            <option value="20" <?php if ($this->pages == 20) {
              echo 'selected';
            } ?>>20
            </option>
            <option value="30" <?php if ($this->pages == 30) {
              echo 'selected';
            } ?>>30
            </option>
            <option value="50" <?php if ($this->pages == 50) {
              echo 'selected';
            } ?>>50
            </option>
            <option value="100" <?php if ($this->pages == 100) {
              echo 'selected';
            } ?>>100
            </option>
          </select>
        </div>
        <div class="col-12 col-lg-4 order-1 order-lg-4 d-flex justify-content-lg-end mb-3 mb-lg-0">
          <?php if (
            Session::getInstance()->get('kt_login_level') == '1' || Session::getInstance()->get('kt_login_level') == '2' || Session::getInstance()->get('kt_login_level') == '3'
          ) { ?>
            <div class="text-right flex-fill flex-lg-grow-0 mr-2 me-2"><a class="btn btn-sm btn-success btn-block"
                href="<?php echo $this->route . "/registrar"; ?>">
                <i class="fas fa-plus-square"></i> Registrar</a></div>
            <div class="text-right flex-fill flex-lg-grow-0"><a class="btn btn-sm btn-success btn-block"
                href="<?php echo $this->route . "/reclamar"; ?>">
                <i class="fas fa-plus-square"></i> Reclamar</a></div>
          <?php } ?>
        </div>
      </div>
    </div>
    <div class="content-table table-responsive">
      <table class="table table-hover table-administrator tabla-maletas text-left">
        <thead>
          <tr>
            <td>Código</td>
            <td>Aerolínea</td>
            <td>Estado</td>
            <td>Ingreso</td>
            <td>Salida maleta</td>
            <td>Over</td>
            <td>Vuelo</td>
            <td>Salida vuelo</td>
            <td>Tiempo restante</td>
            <td>Margen al registrar</td>
            <td width="100"></td>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($this->lists as $content) { ?>

            <?php $id = $content->maleta_id; ?>
            <?php
            $salida = $this->salidas[$id];
            $pendiente = $content->maleta_estado == '';
            // Los minutos de cada color estan en Core_Model_Vuelos
            $salio = $pendiente && $salida['urgencia'] == 'salio';
            $estilos = [
              'alta' => ['urgente', 'URGENTE'],
              'media' => ['atencion', 'PRÓXIMO'],
              'baja' => ['atiempo', 'A TIEMPO'],
            ];
            $claseFila = '';
            $etiqueta = '';
            if ($salio) {
              // Ya salio y sigue sin reclamar: en rojo, sin etiqueta
              $claseFila = 'urgente';
            } elseif ($pendiente && isset($estilos[$salida['urgencia']])) {
              list($claseFila, $etiqueta) = $estilos[$salida['urgencia']];
            }
            $sinDato = '<span class="sin-dato">—</span>';
            $conexion = $this->list_maleta_aerolinea[$content->maleta_aerolinea_conexion] ?? '';
            ?>
            <tr class="<?= $claseFila; ?>">
              <td><?= $content->maleta_codigo; ?></td>
              <td>
                <?= $this->list_maleta_aerolinea[$content->maleta_aerolinea]; ?>
                <?php if ($conexion != '') { ?>
                  <span class="secundario">Conexión: <?= $conexion; ?></span>
                <?php } ?>
              </td>
              <td><span class="estado<?= $pendiente ? '' : ' estado-reclamada'; ?>"><?= $this->list_maleta_estado[$content->maleta_estado]; ?></span></td>
              <td class="fecha"><?= $content->maleta_fingreso; ?> <span class="secundario"><?= $content->maleta_hingreso; ?></span></td>
              <td class="fecha">
                <?php if ($pendiente) { ?>
                  <?= $sinDato; ?>
                <?php } else { ?>
                  <?= $content->maleta_fsalida; ?> <span class="secundario"><?= $content->maleta_hsalida; ?></span>
                <?php } ?>
              </td>
              <td>
                <?php echo $content->maleta_over_tipo ?: $sinDato;
                $dataOver = [];
                $dataOver['N'] = 'Nacional';
                $dataOver['I'] = 'Internacional';
                if ($content->maleta_over_lugar != '' && $content->maleta_over_tipo == 1) {
                  echo " / " . $dataOver[$content->maleta_over_lugar];
                }

                ?>
              </td>
              <td class="vuelo"><?= $salida['vuelo'] != '—' ? $salida['vuelo'] : $sinDato; ?></td>
              <td class="fecha">
                <?php if ($salida['salida_programada']) { ?>
                  <span data-bs-toggle="tooltip"
                    title="Programada: <?= $salida['salida_programada']; ?>"><?= $salida['salida']; ?> <i
                      class="fas fa-clock text-danger"></i></span>
                <?php } else { ?>
                  <?= $salida['salida'] ?: $sinDato; ?>
                <?php } ?>
              </td>
              <td class="tiempo-restante">
                <?= $pendiente && $salida['tiempo_restante'] != '—' ? $salida['tiempo_restante'] : $sinDato; ?>
                <?php if ($etiqueta != '') { ?>
                  <span class="etiqueta"><?= $etiqueta; ?></span>
                <?php } ?>
              </td>
              <td>
                <?= $content->maleta_minutos_disponibles !== null ? Core_Model_Vuelos::formatoMinutos($content->maleta_minutos_disponibles) : $sinDato; ?>
              </td>
              <td class="text-right">
                <div class="acciones">
                  <?php if (Session::getInstance()->get('kt_login_level') == '1') { ?>
                    <a class="btn btn-azul btn-sm" href="<?php echo $this->route; ?>/manage?id=<?= $id ?>"
                      data-bs-toggle="tooltip" data-placement="top" title="Editar"><i class="fas fa-pen-alt"></i></a>
                    <span data-bs-toggle="tooltip" data-placement="top" title="Eliminar"><a class="btn btn-rojo btn-sm"
                        data-bs-toggle="modal" data-bs-target="#modal<?= $id ?>"><i class="fas fa-trash-alt"></i></a></span>
                  </div>
                <?php } ?>
                <!-- Modal -->
                <div class="modal fade text-left" id="modal<?= $id ?>" tabindex="-1" role="dialog"
                  aria-labelledby="myModalLabel">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h4 class="modal-title" id="myModalLabel">Eliminar Registro</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                      </div>
                      <div class="modal-body">
                        <div class="">¿Esta seguro de eliminar este registro?</div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <a class="btn btn-danger"
                          href="<?php echo $this->route; ?>/delete?id=<?= $id ?>&csrf=<?= $this->csrf; ?><?php echo ''; ?>">Eliminar</a>
                      </div>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
    <input type="hidden" id="csrf" value="<?php echo $this->csrf ?>"><input type="hidden" id="page-route"
      value="<?php echo $this->route; ?>/changepage">
  </div>
  <?php echo $paginacion; ?>
</div>