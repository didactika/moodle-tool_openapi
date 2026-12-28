---
id: RSK
status: draft
origin: code
sourceOfTruth: code
---

# Risks

Exposure: high, medium or low. Architecture: yes when the risk can change the structure of the plugin.

| ID | Risk | Exposure | Architecture | Mitigation | Use cases |
| --- | --- | --- | --- | --- | --- |
| R-001 | A web service token still reads the document while web services are turned off for the site, when Moodle would refuse it. | low | no | The method is off from the start, checks what Moodle checks on the token, its user and its service, and gives only the functions of its service (RN-005). | readDocument |
| R-002 | Moodle changes how it describes its functions or its routes, from which the document is made. | medium | yes | What cannot be described is left out and listed (RN-013, RN-015); the automatic checks run on the first and last Moodle of the branch. | readDocument, generateDocument, rebuildDocument |
| R-003 | A token of the plugin is lost or copied. | medium | no | It only reads, may be limited to functions and addresses, shows its last use and is deleted at once (RN-004, RN-010). | createToken, deleteToken |
| R-004 | Trying an operation changes real data of the site. | medium | no | Only whoever has `tool/openapi:manage` opens the viewer, and Moodle asks for its own credential. | tryOperation |
| R-005 | The lines for Moodle 4.5 to 5.2 and for Moodle 5.3 stop behaving the same. | low | no | They share the services, the texts and the tests; only the look of the pages and of the viewer differs. | browseCatalog |
