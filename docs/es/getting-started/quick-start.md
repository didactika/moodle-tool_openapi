---
title: Inicio rápido
summary: "De una instalación nueva a una primera petición autorizada."
order: 20
---

De una instalación nueva a una primera petición autorizada. Cinco minutos, con acceso de administrador del sitio.

## 1. Instalar

Descomprima el plugin en `admin/tool/openapi` (en Moodle 5.1 y 5.2 es `public/admin/tool/openapi`, porque 5.1 movió la
raíz web) y visite **Administración del sitio → Notificaciones**. Las demás formas de instalarlo están en
[instalación](page:getting-started/installation).

## 2. Encontrarlo

**Administración del sitio → Extensiones → Herramientas de administración → Documentación OpenAPI.**

Hay dos páginas, y la barra de pestañas está en ambas:

- **Control de acceso**: quién puede leer el documento. Es donde se abre el plugin.
- **Documentación**: el visor, las descargas y la caché.

## 3. Mirar el catálogo antes de abrir nada

No hace falta activar ningún método de acceso para ver el documento. Vaya a **Documentación → Abrir el visor
interactivo**. Las páginas de este plugin responden a las capacidades de Moodle, no a los métodos de acceso, así que un
administrador siempre puede llegar al catálogo.

Si solo quería leer la especificación, ya está: descárguela como JSON o YAML desde la misma página.

## 4. Decidir quién más puede leerlo

Los métodos de acceso controlan **una sola URL**:

```
<su sitio>/admin/tool/openapi/openapi.php
```

La página de control de acceso lo explica, con la dirección de su sitio y un botón para copiarla. Ahora mismo todos los
métodos están desactivados, así que esa URL responde `403` a todos.

Elija el que corresponda a quien pregunta:

| Quién pregunta | Método |
| --- | --- |
| Un desarrollador con cuenta de Moodle | Sesión de Moodle |
| Un servidor propio con dirección fija | Dirección IP |
| Una integración sin cuenta de Moodle | Token del plugin |
| Una integración que ya tiene un token de servicio web | Token de servicio web existente |

Un token de servicio web existente abre el documento solo mientras Moodle le dejaría llamar a una función: los servicios web
y el protocolo REST o RESTful deben estar activados en el sitio, el token debe ser permanente y su usuario necesita la
capacidad de ese protocolo (`webservice/rest:use` o `webservice/restful:use`).

La descripción completa de cada uno está en [control de acceso](page:concepts/access-control).

## 5. Emitir un token

Si es un token del plugin: active **Token del plugin** y pulse la rueda dentada de esa fila.

**Crear token**, póngale un nombre que diga para quién es y guarde. El token se muestra **una sola vez**, en la página en
la que se aterriza. Cópielo entonces: solo se guarda un resumen SHA-256, así que nadie puede recuperarlo después.

Dos restricciones opcionales, desactivadas por defecto:

- *Restringir a servicios web concretos*: elija exactamente qué funciones puede ver documentadas este token.
- *Permitir solo peticiones desde determinadas direcciones IP*: el mismo tipo de restricción que puede llevar un token de
  servicio web de Moodle.

## 6. Hacer la petición

```console
curl -fsS -H "Authorization: Bearer <su token>" \
  'https://moodle.example/admin/tool/openapi/openapi.php?format=yaml'
```

El token va en la cabecera, nunca en la cadena de consulta: un parámetro de consulta acaba en los registros del servidor
web, en los proxies y en el historial del navegador.

Si recibe `403 {"error":"access_denied"}`, siga la [resolución de problemas](page:guides/troubleshooting): las causas
habituales son que el método sigue desactivado, que la cabecera no llega a PHP o que el token tiene una restricción de IP.

## 7. Opcional: probar una llamada real

El **Try it out** del visor envía una petición real al punto de acceso REST de Moodle. Eso exige los servicios web de
Moodle activados, algo independiente de este plugin (véase [el visor](page:guides/viewer)). El visor avisa si están
desactivados.

## Siguientes pasos

- Acotar lo que ve una integración: [tokens](page:guides/tokens).
- Entender el documento descargado: [el documento generado](page:concepts/openapi-document).
- Mantener una copia al día automáticamente: [automatización](page:guides/automation).
