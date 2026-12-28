---
title: Reglas de IP
summary: "Autorizar una red sin credencial."
order: 20
---

Una regla de IP autoriza una petición **por su procedencia, sin ninguna credencial**. Es la herramienta adecuada para un
servidor propio en una dirección fija (un sitio de documentación, un generador interno, un ejecutor de integración continua
con IP de salida estática) y la equivocada para lo demás.

**Dónde:** Control de acceso → la rueda dentada de *Dirección IP*.

## Antes de usarlo

Cualquiera que llegue al sitio desde una dirección de la lista queda autorizado. No hay segundo factor ni nada que robar.

Dos errores que conviene nombrar:

- **No incluya una dirección de salida compartida.** Una pasarela NAT de oficina, un rango de salida compartido de un
  proveedor en la nube o un concentrador VPN meten en la lista a todos los que están detrás.
- **No incluya una dirección que no controle.** Una dirección puede reasignarse; la regla no lo nota.

Si no puede descartar ambas cosas con tranquilidad, emita un [token](page:guides/tokens).

## Crear una regla

**Añadir regla de IP** pide:

- **Dirección IP o rango CIDR**: una dirección (`192.0.2.1`) o un rango (`192.0.2.0/24`), varios separados por comas. Usa
  `address_in_subnet()`, la misma función que las restricciones de IP de los tokens de Moodle.
- **Descripción**: qué es esta entrada. Una regla sin descripción es una que nadie se atreve a borrar dos años después.
- **Restringir a servicios web concretos**: desactivado por defecto, es decir, todo el catálogo.
- **Activada**: una regla puede desactivarse sin borrarla, que es lo que se quiere al diagnosticar si es la que deja pasar
  algo.

## Cómo se combinan

Las reglas se prueban en orden y gana la primera activada que coincide; su alcance es el que recibe quien llama. Una regla
desactivada se salta.

Si ninguna coincide, este método se abstiene y le toca al siguiente método activado: los cuatro se combinan con O. La
petición solo se rechaza cuando ninguno la acepta.

## Borrar una regla

Se borra por completo, con un paso de confirmación. A diferencia de un token, no hay rastro que conservar: una regla de IP
es configuración del sitio.
