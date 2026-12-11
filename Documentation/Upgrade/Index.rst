..  include:: /Includes.rst.txt

..  _upgrade:

=======
Upgrade
=======

..  _upgrade-2-0:

Upgrading to version 2.0
========================

Version 2.0 supports TYPO3 13.4 and 14.3 with PHP 8.2 or newer. Support for
TYPO3 11 and 12 and for PHP versions older than 8.2 was dropped.

..  _upgrade-2-0-content-element:

The plugin is a content element type now
----------------------------------------

The plugin is no longer a "General plugin" (:sql:`CType` ``list`` with a
``list_type``), but registered as its own content element type
``letitsnow_letitsnow``. TYPO3 13 deprecated the ``list_type`` and TYPO3 14
removed it.

Migrate existing content elements **before** or right after upgrading TYPO3:

#.  Go to the module :guilabel:`Admin Tools > Upgrade`.

#.  Open :guilabel:`Upgrade Wizard` and run the wizard
    :guilabel:`Migrate the "Let it snow!" plugin to a content element`.

The wizard converts the content elements and the permissions of backend user
groups. Run the :guilabel:`Analyze Database Structure` afterwards.

..  note::
    The wizard needs the database column ``list_type`` of the table
    ``tt_content``. TYPO3 removes unused columns only when you explicitly
    delete them in the database analyzer, so run the wizard before you
    remove them.
