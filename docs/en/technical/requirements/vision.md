---
id: VIS
status: draft
origin: code
sourceOfTruth: code
---

# Vision

## Problem

Moodle shows its web service functions on a page for administrators, in a form that no tool reads. Whoever connects a system to the site copies names and types by hand, and finds out about a change when something fails.

## Users

- Whoever connects a system to the site: they read the document or generate a client from it.
- Administrators, who decide who reads it and give the credentials.
- Whoever runs the server, who generates and compares documents before and after an update.

## Goals

- The document says what the site has installed, without writing it by hand.
- Nobody reads it until the administrator decides so, and each reader sees only what is meant for them.
- A credential to read the document cannot call any function.
- What a client would notice is known before an update.

How success is measured is not known yet: Q-001.

## Out of scope

- Changing the functions, the services or the web service tokens: Moodle does that.
- Calling functions on behalf of someone: the viewer sends the request to Moodle, which decides.
- Describing the answers in XML of the REST protocol, or the SOAP protocol.
