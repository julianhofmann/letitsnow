..  include:: /Includes.rst.txt

..  _installation:

============
Installation
============

The extension needs to be installed like any other extension of TYPO3 CMS.
Get the extension by one of the following methods:

..  _installation-composer:

Using Composer
==============

In a :ref:`Composer-based TYPO3 installation <t3start:install>` run:

..  code-block:: bash

    composer require xitnelat/letitsnow

In Composer-based installations the extension is activated automatically.

..  _installation-legacy:

Without Composer
================

In a legacy installation without Composer you can install the extension from
the TYPO3 Extension Repository (`TER`_):

#.  Go to the module :guilabel:`Admin Tools > Extensions`.

#.  Switch to :guilabel:`Get Extensions` and search for the extension key
    *letitsnow*.

#.  Import and activate the extension.

You can also download the ZIP file from `TER`_ and upload it in the Extension
Manager.

Afterwards :ref:`configure the extension <configuration>`.

..  _TER: https://extensions.typo3.org/extension/letitsnow/
