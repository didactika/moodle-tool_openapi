---
title: Permisos
summary: "Las capacidades del plugin y quién las tiene por defecto."
order: 40
---

Las tres se comprueban en el contexto del sistema. Por defecto solo las tiene el rol de gestor; los administradores del
sitio superan cualquier comprobación de capacidades.

| Capacidad | Nombre en pantalla | Roles por defecto | Permite |
|---|---|---|---|
| `tool/openapi:manage` | Gestionar los ajustes, los tokens y las reglas de IP de la documentación OpenAPI | Gestor | Las páginas del plugin: los métodos de acceso, los tokens, las reglas de IP, el visor, las descargas y la purga de la caché. Tiene riesgo de configuración |
| `tool/openapi:view` | Ver la documentación OpenAPI | Gestor | Con el método *Sesión de Moodle*, leer el documento de un servicio (`?service=`) |
| `tool/openapi:viewfullcatalog` | Ver el catálogo completo de servicios web con una sesión de Moodle | Gestor | Con el método *Sesión de Moodle*, leer todo el catálogo |

Las dos capacidades `view` solo cuentan mientras el método *Sesión de Moodle* esté activado, véase
[control de acceso](page:concepts/access-control#sesión-de-moodle). El visor y las descargas solo exigen
`tool/openapi:manage`.
