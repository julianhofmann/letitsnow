..  include:: /Includes.rst.txt

..  _configuration:

=============
Configuration
=============

"Let it snow!" can be used in two different (mutually exclusive) ways: for
the whole site or on selected pages with a content element.

..  contents::
    :local:

..  _configuration-global:

Global
======

The extension ships TypoScript for the *global* usage that adds snow to all
pages of a site:

#.  Switch to the root page of your site.

#.  Go to the module :guilabel:`Site Management > TypoScript`,
    choose :guilabel:`Edit TypoScript Record` and switch to the tab
    :guilabel:`Includes`.

#.  Select :guilabel:`Let it snow: Global (letitsnow)` at the field
    :guilabel:`Include static (from extensions)`.

..  figure:: /Images/LetitsnowIncludeTypoScriptGlobal.png
    :alt: Including the global TypoScript template

    Including the global TypoScript template

..  _configuration-plugin:

Plugin
======

The extension ships other TypoScript that needs to be included for the
*plugin-based* usage on selected pages:

#.  Switch to the root page of your site.

#.  Go to the module :guilabel:`Site Management > TypoScript`,
    choose :guilabel:`Edit TypoScript Record` and switch to the tab
    :guilabel:`Includes`.

#.  Select :guilabel:`Let it snow: Plugin (letitsnow)` at the field
    :guilabel:`Include static (from extensions)`.

..  figure:: /Images/LetitsnowIncludeTypoScriptPlugin.png
    :alt: Including the plugin TypoScript template

    Including the plugin TypoScript template

Afterwards place the content element :guilabel:`Let it snow!` on the desired
page. It is registered as its own content element type and can be found in
the tab :guilabel:`Plugins` of the new content element wizard.

..  figure:: /Images/LetitsnowCreateNewContentElementGeneral.png
    :alt: Creating the content element

    Creating the content element

..  figure:: /Images/LetitsnowCreateNewContentElementPlugin.png
    :alt: Selecting the plugin

    Selecting the plugin
