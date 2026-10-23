# UnifiedTaskOverview

## Installation
Execute

    composer require mediawiki/unified-task-overview ~1
within MediaWiki root or add `hallowelt/unifiedtaskoverview` to the
`composer.json` file of your project

## Activation
Add

    wfLoadExtension( 'UnifiedTaskOverview' );
to your `LocalSettings.php` or the appropriate `settings.d/` file.

## The `<mytasks />` tag
Lists the open tasks the current user is assigned to, from all namespaces and from all
instances.

    <mytasks />
    <mytasks types="foo" />
    <mytasks types="foo,bar" />

The `types` attribute names the kinds of task the list shows, by the keys they are
registered with in the `TaskTypeRegistry` (see below). Left empty, all types are shown.
Every type that registers a droplet is offered as a droplet of its own, which inserts the
list preset to that type; the inspector of the tag lets editors combine any of the types in
one list. The `type` attribute of earlier versions, naming a single type, is still
understood.

The list shows, in this order, the wiki a task originates from (marked with the color of
that instance), its namespace, the page it belongs to, its description and - if it shows
more than one type - its type. Sorting and filtering are available per column; the
namespace column is hidden by default and can be switched back on through the column menu.

## Registering a type of task
UnifiedTaskOverview knows no kinds of task itself. An extension feeding tasks into it makes
them available to `<mytasks />` through the `TaskTypeRegistry` attribute in its
`extension.json`:

    "attributes": {
        "UnifiedTaskOverview": {
            "TaskTypeRegistry": {
                "foo": {
                    "prefixes": [ "foo-task" ],
                    "label": "foo-uto-type-label",
                    "itemLabel": "foo-uto-type-item-label",
                    "headerIsTask": false,
                    "styles": [ "ext.foo.uto.mytasks.styles" ],
                    "droplet": {
                        "name": "foo-uto-droplet-mytasks",
                        "description": "foo-uto-droplet-mytasks-desc",
                        "icon": "droplet-mytasks-foo",
                        "featured": false
                    }
                }
            }
        }
    }

* key (`foo`): the value of the `types` attribute selecting this type. Must not contain a
  comma.
* `prefixes` (required): tasks whose type (`ITaskDescriptor::getType()`) starts with one of
  these are of this type.
* `label` (required): message naming the type in plural ("Foos"), offered in the inspector.
* `itemLabel`: message naming a single task of the type ("Foo"), shown in the type column.
  Defaults to `label`.
* `headerIsTask`: whether the header of the tasks names the task itself instead of the page
  it belongs to. The page column then shows the page the task is stored with, and the
  header goes into the description. Defaults to `false`.
* `styles`: style modules loaded with the tag and the droplet - e.g. for the droplet icon
  and for the editor placeholder of a list showing this type only, which can be targeted
  with
  `.ve-ce-surface .mwstake-components-generictaghandler-tag-mytasks[ data-mwstake-components-generictaghandler-arg-types='foo' ]`.
* `droplet`: registers a droplet `mytasks-foo` inserting `<mytasks types="foo" />`. `name`
  (required) and `description` are messages, `icon` is the CSS class of the droplet icon
  (defaults to the generic icon of UnifiedTaskOverview), `featured` also offers it on the
  "Featured" tab. A distribution not wanting the droplet hides it through
  `$wgContentDropletsExcludeList`.
