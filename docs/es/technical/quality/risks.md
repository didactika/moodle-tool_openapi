---
id: RSK
status: draft
origin: code
sourceOfTruth: code
---

# Riesgos

Exposición: alta, media o baja. Arquitectura: sí cuando el riesgo puede cambiar la estructura del plugin.

| ID | Riesgo | Exposición | Arquitectura | Mitigación | Casos de uso |
| --- | --- | --- | --- | --- | --- |
| R-001 | Un token de servicio web sigue leyendo el documento con los servicios web desactivados en el sitio, cuando Moodle lo rechazaría. | baja | no | El método está desactivado desde el principio, comprueba lo que Moodle comprueba en el token, su usuario y su servicio, y da solo las funciones de su servicio (RN-005). | readDocument |
| R-002 | Moodle cambia cómo describe sus funciones o sus rutas, de las que sale el documento. | media | sí | Lo que no se puede describir se deja fuera y se enumera (RN-013, RN-015); las comprobaciones automáticas se ejecutan en el primer y el último Moodle de la rama. | readDocument, generateDocument, rebuildDocument |
| R-003 | Un token del plugin se pierde o se copia. | media | no | Solo lee, se puede limitar a unas funciones y direcciones, muestra su último uso y se elimina de inmediato (RN-004, RN-010). | createToken, deleteToken |
| R-004 | Probar una operación cambia datos reales del sitio. | media | no | Solo abre el visor quien tiene `tool/openapi:manage`, y Moodle pide su propia credencial. | tryOperation |
| R-005 | Las líneas para Moodle 4.5 a 5.2 y para Moodle 5.3 dejan de comportarse igual. | baja | no | Comparten los servicios, los textos y las pruebas; solo cambia el aspecto de las páginas y del visor. | browseCatalog |
