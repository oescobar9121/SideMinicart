# SideMinicart

## Table of Contents
---
- [Description and Context](#description-and-context)
- [User Guide](#user-guide)
- [Installation Guide](#installation-guide)
- [Enable Module](#enable-module)
- [Disable Module](#disable-module)

## Description and Context
---
- This module changes the default behavior of the Magento shopping cart, displaying it in full height instead of a dropdown dialog box.

## User Guide
---
- Go Outside the module, it is necessary to create the file `app/design/frontend/<Vendor>/<Theme>/Magento_Checkout/web/css/source/_module.less` as an override of the main theme and remove this import:

- `@import 'module/_minicart.less';`
## Installation Guide
---
To correctly install, follow these steps:
- Have an installation of a project in Magento 2.4 or higher.
- Download the SideMinicart module.
- Place the module in the app/code/OEscobar folder.
- After this, apply a setup:upgrade.

## Enable Module
---
- `php bin/magento module:enable OEscobar_SideMinicart`
- `php bin/magento setup:upgrade`
- `php bin/magento setup:di:compile`
- `php bin/magento setup:static-content:deploy`
- `php bin/magento cache:flush`

## Disable Module
---
- `php bin/magento module:disable OEscobar_SideMinicart`
- `php bin/magento setup:upgrade`
- `php bin/magento setup:di:compile`
- `php bin/magento setup:static-content:deploy`
- `php bin/magento cache:flush`
