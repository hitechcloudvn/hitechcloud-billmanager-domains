<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Domain Registrar for BILLmanager"></p>

# HiTechCloud Domain Registrar for BILLmanager: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Registrar module for BILLmanager 6 with .vn contacts, renewals and name servers.

Download: [PowerPoint](hitechcloud-billmanager-domains-en.pptx) · [PDF](hitechcloud-billmanager-domains-en.pdf)

## Domain zones served by one supplier

| Before | With this project |
| --- | --- |
| The owner's data is typed again for each new domain | The owner contact is created once and its id is reused |
| A failed payment can turn into a second registration order | A retry never orders twice; renewal runs once per expiry date |
| Expiry dates in the panel differ from the registry | sync_item writes the real expiry date and status |

## Commands the module handles

<img src="images/features-en.png" alt="Registration; Transfer; Renewal; Name server; Sync; Close">

## How open registers a domain

<img src="images/flow-en.png" alt="Owner contact → Availability → Order and payment → Operation closed">

## What install.sh copies

| Part | What it does |
| --- | --- |
| processing/pmhitechclouddomains | Executable that BILLmanager starts for each command |
| etc/xml/ | billmgr_mod_pmhitechclouddomains.xml: module description and settings form |
| lib/ + vendor/ | hitechcloud-billmanager-core and the HiTechCloud PHP SDK |
| install.sh, uninstall.sh | Copy into /usr/local/mgr5 and clear the XML cache, or remove |

## Install on BILLmanager 6

1. Check SHA256SUMS, unzip and run install.sh as root
2. Add the module HiTechCloud Domains with OTE and token
3. Assign it to your domain zones and set prices

```bash
sha256sum -c SHA256SUMS
unzip hitechcloud-billmanager-domains-vX.Y.Z.zip
sh hitechcloud-billmanager-domains/install.sh

# Integration > Processing modules > Add
#   HiTechCloud Domains
#   Environment: OTE sandbox
#   API token: hbuat_...
```

## Status and limits

- **Not run on a real BILLmanager yet.** Checked with a BILLmanager simulation, and with a .com name on OTE. Test on your own installation first
- **.vn needs legal documents.** HiTechCloud asks for them after the order on my.hitechcloud.vn
- **No suspend or delete.** The User API cannot suspend or delete a domain; suspension changes BILLmanager only
- **Not implemented.** Domain import, whois, document upload and extra fields of single TLDs

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-billmanager-domains-en.pdf)
