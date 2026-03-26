define([
    'mage/translate',
    'Magento_Customer/js/customer-data'
], function($t, customerData) {
    'use strict';

    const minicartMixin = {
        defaults: {
            imports: {
                isQtyChanging: 'minicart_content.item.renderer:isQtyChanging'
            },
            tracks: {
                isQtyChanging: true
            }
        },

        /**
         * Close the minicart.
         */
        closeMinicart() {
            const minicartBlock = document.querySelector('.block.block-minicart');

            minicartBlock.classList.toggle('opened');
            document.body.classList.toggle('minicart-opened');
        },

        /**
         * Close the minicart.
         */
        getFormatedQty() {
            const count = +this.getCartParam('summary_count');
            const word = count === 1 ? $t('Product') : $t('Products');

            return `${count} ${word}`;
        },

        /**
         * Handle the scrolling shadow in the minicart.
         */
        handleScrollShadow() {
            const minicartItemsWrapper = document.querySelector('.minicart-items-wrapper');
            let minicartItems = document.querySelector('ol.minicart-items');
            let observer = null;
            const intersectionCallback = ([{isIntersecting}]) => {
                minicartItemsWrapper.classList.toggle('hide-shadow', isIntersecting);
            };

            const _interval = setInterval(() => {
                minicartItems =  document.querySelector('ol.minicart-items');

                if (!minicartItems || !minicartItems.lastElementChild) return;

                observer = new IntersectionObserver(intersectionCallback, {root: minicartItems, threshold: 1});
                observer.observe(minicartItems.lastElementChild);
                clearInterval(_interval);
            }, 200);

            customerData.get('cart').subscribe(() => {
                minicartItems = document.querySelector('ol.minicart-items');

                if (!minicartItems || !minicartItems.lastElementChild) return;

                observer = new IntersectionObserver(intersectionCallback, {root: minicartItems, threshold: 1});
                observer.observe(minicartItems.lastElementChild);
            });
        },

        /**
         * Get Tax value formatted with the native format of the price
         * Example: <span class="price">$8.28</span>
         * 
         * @returns {HTMLSpanElement}
         */
        getTotalTaxAmount: function () {
            return customerData.get('cart')().tax;
        },

        /**
         * Get base url of website
         * 
         * @returns {void}
         */
        getContinueShoppingUrl: function() {
            window.location.href = window.checkout.baseUrl;
        }
    };

    return target => target.extend(minicartMixin);
});
