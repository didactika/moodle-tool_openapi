---
id: VIS
status: draft
origin: code
sourceOfTruth: code
---

# Visión

## Problema

Moodle muestra sus funciones de servicios web en una página para administradores, en una forma que no lee ninguna herramienta. Quien conecta un sistema al sitio copia nombres y tipos a mano, y se entera de un cambio cuando algo falla.

## Usuarios

- Quien conecta un sistema al sitio: lee el documento o genera un cliente a partir de él.
- Los administradores, que deciden quién lo lee y dan las credenciales.
- Quien lleva el servidor, que genera y compara documentos antes y después de una actualización.

## Objetivos

- El documento dice lo que el sitio tiene instalado, sin escribirlo a mano.
- Nadie lo lee hasta que lo decide el administrador, y cada lector ve solo lo que le corresponde.
- Una credencial para leer el documento no puede llamar a ninguna función.
- Lo que notaría un cliente se sabe antes de una actualización.

Aún no se sabe cómo se mide el éxito: Q-001.

## Fuera del alcance

- Cambiar las funciones, los servicios o los tokens de servicio web: lo hace Moodle.
- Llamar a funciones en nombre de alguien: el visor envía la petición a Moodle, que decide.
- Describir las respuestas en XML del protocolo REST, o el protocolo SOAP.
