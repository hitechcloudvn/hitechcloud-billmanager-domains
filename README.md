<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Domain Registrar for BILLmanager: Registrar module for BILLmanager 6 with .vn contacts, renewals and name servers"></p>

# HiTechCloud Domain Registrar for BILLmanager

**English** · [Tiếng Việt](README.vi.md)

Registrar module `pmhitechclouddomains` for ISPsystem BILLmanager 6, product type `domain`. It registers, transfers and renews .vn and international domains on your [my.hitechcloud.vn](https://my.hitechcloud.vn) reseller account through the public User API. The shared code is [hitechcloud-billmanager-core](https://github.com/hitechcloudvn/hitechcloud-billmanager-core), bundled in the release zip.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-billmanager-domains-en.pptx), [PDF](docs/presentation/hitechcloud-billmanager-domains-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="Commands the module handles: Registration; Transfer; Renewal; Name server; Sync; Close"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Owner contact → Availability → Order and payment → Operation closed"></p>

## Install

1. Download `hitechcloud-billmanager-domains-vX.Y.Z.zip` from [Releases](https://github.com/hitechcloudvn/hitechcloud-billmanager-domains/releases), check it against `SHA256SUMS`, unzip it on the BILLmanager server and run `sh hitechcloud-billmanager-domains/install.sh` as root. It copies `processing/pmhitechclouddomains`, `etc/xml/billmgr_mod_pmhitechclouddomains.xml` and `lib/hitechcloud-billmanager-domains/` into `/usr/local/mgr5` and clears the BILLmanager XML cache.
2. BILLmanager: *Integration → Processing modules → Add → HiTechCloud Domains*. Fill the settings below; *Check connection* calls `GET /details`.
3. Assign the module to your domain zones (tariffs of type *Domain names*) and set your selling prices.

## Settings

| Setting | Meaning |
|---|---|
| Environment | *Production* (`api.hitechcloud.vn`) or *OTE sandbox* (`ote.hitechcloud.vn`: reads your real account, every order/payment is simulated). Start with OTE. |
| API token | Personal access token `hbuat_…` from my.hitechcloud.vn (recommended; required with 2FA). Stored encrypted by BILLmanager. |
| Email / Password | Only without a token. Each BILLmanager call is a new process, so a password means one sign-in per call (rate limited). |
| Pay from account credit | Pay HiTechCloud invoices (order, renewal, upgrade) from your balance. Off: pay them on my.hitechcloud.vn and restart the operation. |
| Suspension | What to do when the User API cannot suspend: fail with a task, or change the status in BILLmanager only. |
| Create contacts | Create the owner contact on my.hitechcloud.vn from the BILLmanager domain contact (once, its id is stored as the contact's external id). Off: the domain uses your account's default contact. |

Default *Suspension* for domains is "BILLmanager only": the User API cannot suspend a domain.

## Command mapping

| BILLmanager command | HiTechCloud User API | Completion |
|---|---|---|
| `open` (registration) | `POST /contact` (owner, once) → `POST /domain/lookup` (availability, TLD id) → `POST /domain/order` `action=register`, name servers, contacts → `POST /invoice/{id}/credit`. A retry never orders twice | `domain.open` |
| `transfer` | same with `action=transfer` and the EPP code from the service parameter `auth_code` | `domain.open` |
| `prolong` | `POST /domain/{id}/renew` (years = period / 12) + credit, once per expiry date | `service.postprolong` |
| `update_ns` | `PUT /domain/{id}/ns` (service parameters `ns0`…`ns9`) | none |
| `cancel_prolong` | `PUT /domain/{id}/autorenew` off | none |
| `close` | `PUT /domain/{id}/autorenew` off: **the User API cannot delete a domain**; it simply expires | `service.postclose` |
| `suspend` / `resume` | no User API → BILLmanager only (default) or fail | `service.postsuspend` / `service.postresume` |
| `sync_item` | `GET /domain/{id}`: expiry date and status | `service.setexpiredate`, `service.setstatus` |
| `get_contact_type` | owner, admin, tech, bill; name servers required; EPP code required for transfers | stdout |
| `check_connection`, `tune_connection`, `setparam` | `GET /details` / form lists / nothing to forward | `service.postsetparam` |

## Notes and limitations

1. .vn registrations need the registrant's legal documents; HiTechCloud asks for them after the order on my.hitechcloud.vn.
2. An unpaid upstream invoice makes the operation fail with the reason (BILLmanager retries it); top up the balance.
3. Not implemented: domain `import`, `whois` (BILLmanager uses its own whois), document upload/verification commands, extra per-TLD fields.
4. **Not run on a real BILLmanager** (commercial software; the trial needs a dedicated server, none was available). Tested with the protocol simulation of the core and on OTE (below). Test on your BILLmanager with the OTE environment first.

## Tested

1. CI: the real executable is run like BILLmanager runs it against a simulated BILLmanager (SQLite database with BILLmanager's columns, fake `mgrctl`) and a stateful mock of the User API: registration with contact creation, retry without a second order, transfer with EPP code, renewal once per period, name servers, sync, close, suspension modes, unavailable domain.
2. OTE: 27/12/2026, a new .com name: `open` (contact creation, `service_profile2processingmodule.edit`, order, payment, `domain.open`), `sync_item` (expiry date + status 2), `prolong`, `update_ns`, `close` (auto-renew off) passed against the real OTE API; `suspend`/`resume` refused as designed with the default "fail" setting used in the test.

## License

MIT

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
