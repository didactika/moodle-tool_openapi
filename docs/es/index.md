---
title: Documentación OpenAPI
summary: "Publica el catálogo de servicios web del sitio como documento OpenAPI."
order: 1
---

`tool_openapi` publica las funciones de servicio web instaladas en un sitio Moodle como documento OpenAPI 3.1, con un
visor Swagger UI incluido y cuatro formas independientes de controlar quién puede leerlo. Describe lo que el sitio tiene
realmente instalado, de modo que un plugin que añade funciones añade operaciones.

**Cerrado por defecto.** En una instalación nueva todos los métodos de acceso están desactivados y el punto de acceso
responde `403` a cualquiera.

![La página Control de acceso con la dirección del documento y los cuatro métodos de acceso, desactivados](asset:es/access-control.png)

## Por dónde empezar

- [Instalar el plugin](page:getting-started/installation) y seguir el [inicio rápido](page:getting-started/quick-start).
- Decidir quién puede leer el documento en [control de acceso](page:concepts/access-control).
- Entender [el documento generado](page:concepts/openapi-document).
- Explorar el catálogo en [el visor](page:guides/viewer) o [automatizarlo](page:guides/automation).
- Consultar [el punto de acceso](page:reference/endpoint), los [ajustes](page:reference/settings), los
  [permisos](page:reference/permissions), la [compatibilidad](page:reference/compatibility) y la
  [privacidad](page:reference/privacy).
- Ver cómo está construido el plugin en la [documentación técnica](page:technical/index).
