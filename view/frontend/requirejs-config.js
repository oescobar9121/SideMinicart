/**
 * @author    Osvaldo Escobar Arrieta
 * @copyright Copyright © 2023 Osvaldo Escobar Arrieta ()
 * @module    OEscobar/SideMinicart
 */
 
const config = {
    config: {
        mixins: {
            /**
             * Mixin to extend and improve native minicart functionality
             */
            'Magento_Checkout/js/view/minicart': {
                'OEscobar_SideMinicart/js/view/minicart-mixin': true
            },

            /**
             * Initialize the item renderer mixin.
             */
            'Magento_Checkout/js/view/cart-item-renderer': {
                'OEscobar_SideMinicart/js/view/cart-item-renderer-mixin': true
            },

            /**
             * Sidebar Mixin for Magento sidebar widget.
             */
            'Magento_Checkout/js/sidebar': {
                'OEscobar_SideMinicart/js/sidebar-mixin': true
            }
        }
    }
};
