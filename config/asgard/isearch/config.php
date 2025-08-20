<?php

return [
    'name' => 'Isearch',

    'queries' => [
        'iblog' => true,
        'icommerce' => true,
        'page' => false,
        'iplaces' => false,
        'itourism' => false,
        'iperformer' => false,
    ],
    'route' => 'isearch.search',
 
 /*Layout Posts - Index */
 'layoutIndex' => [
  'default' => 'four',
  'options' => [
   'four' => [
    'name' => 'four',
    'class' => 'col-12 col-sm-6 col-md-4 col-xl-3 mb-3 mb-lg-4',
    'icon' => 'fa fa-th-large',
    'status' => true,
   ],
   'three' => [
    'name' => 'three',
    'class' => 'col-6 col-md-4 col-lg-4',
    'icon' => 'fa fa-square-o',
    'status' => true,
   ],
   'one' => [
    'name' => 'one',
    'class' => 'col-12',
    'icon' => 'fa fa-align-justify',
    'status' => true,
   ],
  ],
 ],
 
 /*  Styles Isearch Page*/
 'indexItemListAttributes' => [
  'layout' => 'item-list-layout-6',
  'withCreatedDate' => false,
  'withCategory' => false,
  'categoryColor' => 'text-secondary',
  'categoryTextSize' => '13',
  'categoryTextWeight' => 'font-600',
  'categoryMarginT' => 'mt-3',
  'withViewMoreButton' => true,
  'withSummary' => false,
  'buttonSize' => 'button-small rounded-pill',
  'buttonLayout' => 'rounded',
  'buttonTextSize' => 14,
  'titleTextTransform' => 'text-capitalize',
  'titleTextWeight' => 'font-weight-bold',
  'titleHeight'=>'auto',
  'titleTextSize' => '18',
  'titleTextSizeMobile' => '15',
  'titleMarginB' => 'mb-2 mb-lg-3',
  'titleMarginT' => 'mt-2 mt-lg-3',
  'titleAlignVertical' => 'align-items-start',
  'titleColor' => 'text-info',
  'numberCharactersTitle' => 40,
  'imageAspect' => '4/3',
  'imageBorderRadio' => '10',
 ],
    /*
|--------------------------------------------------------------------------
| Repositories Data
|--------------------------------------------------------------------------
*/
"repositories" => [
    ['label' => 'Entradas', 'value' => "Modules\Iblog\Repositories\PostRepository"],
    ['label' => 'Productos', 'value' => "Modules\Icommerce\Repositories\ProductRepository"],
    ['label' => 'Categorias Blog', 'value' => "Modules\Iblog\Repositories\CategoryRepository"],
    ['label' => 'Categorias Productos', 'value' => "Modules\Icommerce\Repositories\CategoryRepository"],
    ['label' => 'Anuncios', 'value' => "Modules\Iad\Repositories\AdRepository"],
    ['label' => 'Lugares', 'value' => "Modules\Iplaces\Repositories\PlaceRepository"],
    ['label' => 'Páginas', 'value' => "Modules\Page\Repositories\PageRepository"],
    ['label' => 'Organizaciones', 'value' => "Modules\Isite\Repositories\OrganizationRepository"],
    ['label' => 'Todos', 'value' => "all"],
],

    /*
|--------------------------------------------------------------------------
| Filters from Isite -  Index General
|--------------------------------------------------------------------------
*/
    'filters' => [

        'searchRepositories' => [
            'name' => 'searchRepositories',
            'classes' => 'col-sm-12 col-lg-12 form-group-select',
            'status' => true,
            'isExpanded' => false,
            'type' => 'select',
            'repository' => 'Modules\Isearch\Repositories\SearchRepository', //Repo Get Data
            'repoMethod' => 'getRepositoriesFromSetting', //Method in Repo to Gsssset Data
            'emitTo' => 'itemsListGetData', // Listener (ItemList) - To emit
            'repoAction' => 'filter', // Query Filter - To emit
            'repoAttribute' => 'repository', // Query Filter - To emit
            'listener' => null,
            'isCollapsable' => false,
            'withTitle' => false,
            'withSubtitle' => true,
            'getDataAfterSelected' => true, //Solo en caso q el 'repoMethod' no sea el getItemsBy
            'defaultSelectedSetting' => 'isearch::repoSearch', // 'setting name' to get the default selected (first request),
            'showFirstOptionSelect' => false, //No muestre la opcion "seleccione etc etc"
        ],

    ],

    /*
|--------------------------------------------------------------------------
| Pagination to the index page
|--------------------------------------------------------------------------
*/
    'pagination' => [
        'show' => true,
        /*
  * Types of pagination:
  *  normal
  *  loadMore
  *  infiniteScroll
  */
        'type' => 'normal',
    ],
];
