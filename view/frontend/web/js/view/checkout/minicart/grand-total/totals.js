/**
 * @author      Osvaldo Escobar Arrieta
 * @copyright   Copyright © 2024 Osvaldo Escobar Arrieta ()
 * @module      OEscobar/SideMinicart
 */

define([
    'uiComponent',
    'Magento_Customer/js/customer-data'
], function (Component, customerData) {
    'use strict';

    return Component.extend({
        /**
         * @override
         */
        initialize: function () {
            this._super();
            this.cart = customerData.get('cart');
        }
    });
});
