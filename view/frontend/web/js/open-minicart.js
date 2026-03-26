define(function() {
    'use strict';

    /**
     * Toggle the minicart block when the showcart action button is clicked.
     *
     * @param {Event} e - The click event.
     */
    return function () {
        const element = arguments[1];
        const actionButton = element.querySelector('.action.showcart');
        const minicartBlock = element.querySelector('.block-minicart');

        actionButton.addEventListener('click', e => {
            e.preventDefault();

            minicartBlock.classList.toggle('opened');
            document.body.classList.toggle('minicart-opened');
        });
    };
});
