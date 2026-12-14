-- Alertas de salida por aerolinea
-- Cada aerolinea puede activar o desactivar la alerta y tener sus propios minutos.
-- Si la alerta esta activa y no tiene minutos (NULL) se usa info_pagina_alerta_minutos.
-- Todas las aerolineas existentes quedan con la alerta desactivada.

ALTER TABLE aerolineas
  ADD aerolinea_alerta_activa TINYINT(1) NOT NULL DEFAULT 0,
  ADD aerolinea_alerta_minutos INT NULL;

-- Una alerta por vuelo, destino (normal/over) y aerolinea: en un mismo vuelo
-- puede haber maletas de varias aerolineas (conexiones) con tiempos distintos.
ALTER TABLE alertas_vuelo
  ADD alerta_aerolinea VARCHAR(20) NOT NULL DEFAULT '' AFTER alerta_destino,
  DROP INDEX uk_alerta,
  ADD UNIQUE KEY uk_alerta (alerta_vuelo_id, alerta_destino, alerta_aerolinea);
