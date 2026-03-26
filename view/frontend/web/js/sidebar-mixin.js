define([
    'jquery'
], function ($) {
    'use strict';
    /**
     * Sidebar Mixin for Magento sidebar widget.
     * This mixin extends the sidebar widget with additional functionality.
     */
    const sidebarMixin = {
        _calcHeight: () => null
    };

    return sidebarWidget => {
        $.widget('mage.sidebar', sidebarWidget, sidebarMixin);

        return $.mage.sidebar;
    };
});
