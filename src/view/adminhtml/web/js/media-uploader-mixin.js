/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery'
], function ($) {
    'use strict';

    const addedExtensions = ['mp4', 'pdf', 'svg', 'webp', 'zip'];

    /**
     * Lets the check of Magento 2.4.7 and newer, which only knows its own image types, accept the added ones. Their
     * content type is replaced, because Magento would resize the images and convert them to other formats.
     *
     * @param {Function} checkFile
     * @returns {Function}
     */
    function acceptAddedExtensions(checkFile) {
        return function (file, files) {
            let acceptedFile;

            if (addedExtensions.indexOf((file.extension || '').toLowerCase()) === -1) {
                return checkFile(file, files);
            }

            acceptedFile = checkFile(Object.assign({}, file, {extension: 'png'}), files);

            return acceptedFile && Object.assign(
                {},
                acceptedFile,
                {extension: file.extension, type: 'application/octet-stream'}
            );
        };
    }

    return function (mediaUploader) {
        $.widget('mage.mediaUploader', mediaUploader, {
            /**
             * Creates the uploader of the media gallery with the added file types.
             *
             * @private
             */
            _create: function () {
                const library = window.Uppy,
                    url = this.element.find('#fileUploader').attr('data-url') || '';

                if (!library || url.indexOf('/wysiwyg_images/upload') === -1) {
                    this._super();

                    return;
                }

                window.Uppy = Object.create(library, {
                    Uppy: {
                        value: class extends library.Uppy {
                            /**
                             * @param {Object} options
                             */
                            constructor(options) {
                                super(Object.assign({}, options, {
                                    onBeforeFileAdded: acceptAddedExtensions(options.onBeforeFileAdded)
                                }));
                            }
                        }
                    }
                });

                try {
                    this._super();
                } finally {
                    window.Uppy = library;
                }
            }
        });

        return $.mage.mediaUploader;
    };
});
