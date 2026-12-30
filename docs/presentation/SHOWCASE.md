<p align="center"><img src="images/banner-en.png" alt="HiTechCloud Dedicated Server for ClientExec"></p>

# HiTechCloud Dedicated Server for ClientExec: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

ClientExec server plugin that sells HiTechCloud Dedicated Server from your own store.

Download: [PowerPoint](hitechcloud-clientexec-dedicated-en.pptx) · [PDF](hitechcloud-clientexec-dedicated-en.pdf)

## Physical servers, sold like any other plan

| Before | With this project |
| --- | --- |
| Physical server orders are retyped by hand into the supplier portal | Create places the order and pays it from your credit |
| A failed payment can turn into a second order | The service ID is stored first; PayUpstreamInvoice settles it later |
| Trying a new integration means paying for real services | A yes/no switch sends every call to the OTE sandbox |

## What the ClientExec plugin does

<img src="images/features-en.png" alt="Create from ClientExec; What you can sell; Renewal by action; Pay an open invoice; Suspend by power; Upgrade and delete">

## From paid invoice to a physical server

<img src="images/flow-en.png" alt="Create → Order and store ID → Credit payment → Later renewals">

## What the plugin is made of

| Part | What it does |
| --- | --- |
| PluginHitechclouddedicated.php | Plugin class of the Dedicated Server & Colocation group |
| Server settings | Encrypted API token, OTE sandbox switch, pay with credit, test connection |
| Package settings | HiTechCloud product id, billing cycle, config options JSON, suspension mode |
| hitechcloud-clientexec-core | BaseServerPlugin with all the logic, bundled in vendor/ |

## Install on ClientExec

1. Extract the release zip into plugins/server/
2. Add a server with this plugin, token and OTE sandbox on
3. Set the HiTechCloud product id and cycle in each product

```bash
cd /path/to/clientexec
unzip hitechcloud-clientexec-dedicated-vX.Y.Z.zip \
  -d plugins/server/

# Settings > Products > Servers > add server
#   plugin: HiTechCloud Dedicated Server & Colocation
#   API token: hbuat_...
#   OTE sandbox: yes
```

## Check these before you sell

- **Not run in a real ClientExec yet.** No licence was available. API calls ran on OTE; the ClientExec side has unit tests with stubs. Try staging first
- **Renewal is not automatic.** ClientExec has no renewal hook for server plugins: run RenewUpstream or automate it
- **No product import.** Products are created by hand: ClientExec documents no API for that. Needs ClientExec 6.x and PHP 8.1+
- **Power off is not cancellation.** A suspended server is powered off but stays billed to your HiTechCloud account until you cancel it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-clientexec-dedicated-en.pdf)
