define([
    'jquery',
    'underscore',
    'Magento_Customer/js/customer-data',
    'Magento_Ui/js/modal/alert',
    'uiComponent'
], function ($, _, customerData, alert) {
    'use strict';

    const itemRendererMixin = {
        defaults: {
            updateProductUrl: window.checkout.updateItemQtyUrl,
            isQtyChanging: false,
            tracks: {
                showRegularPrice: true,
                isQtyChanging: true
            }
        },

        /**
         * Initialize the item renderer mixin.
         * Binds necessary functions and sets up event handling.
         */
        initialize() {
            this._super();

            this._updateQty = this._updateQty.bind(this);
            this.handleClick = this.handleClick.bind(this);
            this.onChange = this.onChange.bind(this);

            this._debounceUpdate = _.debounce((id, qty) => {
                this.isQtyChanging = true;

                this._updateQty(id, qty).always(() => {
                    this.isQtyChanging = false;
                });
            }, 400);

            customerData.get('cart').subscribe(() => {
                this.isQtyChanging = false;
            });
        },

        /**
         * Perform an AJAX request.
         *
         * @param {string} url - The URL for the AJAX request.
         * @param {Object} data - The data to send with the request.
         * @returns {Promise} A Promise that resolves to the response of the AJAX request.
         * @private
         */
        _ajax(url, data) {
            $.extend(data, {
                'form_key': $.mage.cookies.get('form_key')
            });

            return $.ajax({
                url: url,
                data: data,
                type: 'post',
                dataType: 'json'
            }).done(function (response) {
                if (!response.success) {
                    alert({
                        content: $.mage.__(response['error_message'])
                    });
                }
            });
        },

        /**
         * Handle click events on item buttons.
         *
         * @param {Object} data - The data associated with the item.
         * @param {Event} event - The click event.
         */
        handleClick(data, event) {
            let { item_id: id} = data;
            const { currentTarget } = event;
            const targetButton = $(currentTarget);
            const input = targetButton.siblings('input');
            let actualQty = +input.val();
            const action = targetButton.data().action;

            if (actualQty === 2 && action === 'decrease') targetButton.prop('disabled', true);

            actualQty += action === 'increase' ? 1 : -1;

            input.val(actualQty);

            this._debounceUpdate(id, actualQty);
            this.isQtyChanging = true;
        },

        /**
         * Handle changes in item quantity.
         *
         * @param {Object} data - The data associated with the item.
         */
        onChange(data) {
            const { item_id: id, qty } = data;

            if (!this.isQtyChanging) {
                this._debounceUpdate(id, qty);
            }
        },

        /**
         * Update the item quantity via AJAX.
         *
         * @param {string} id - The ID of the item.
         * @param {number} qty - The new quantity.
         * @returns {Promise} A Promise that resolves to the response of the AJAX request.
         * @private
         */
        _updateQty(id, qty) {
            return this._ajax(
                this.updateProductUrl,
                {
                    'item_id': id,
                    'item_qty': qty
                }
            );
        },

        /**
         * Check if the decrease button can be enabled.
         *
         * @param {HTMLElement} elem - The HTML element of the button.
         * @param {Object} data - The data associated with the item.
         */
        onAfterRender(_iten, _component) {
            const { special_price_value: specialPriceValue } = _component;

            _component.showRegularPrice = !!specialPriceValue;
        }
    };

    return target => target.extend(itemRendererMixin);
});
