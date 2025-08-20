<?php
 
 return [
  'timer' => [
   'name' => 'custom::timer.name',
   'value' => null,
   'type' => 'fullDate',
   'props' => [
    'label' => 'icustom::timer.name',
    'entity' => "Modules\Setting\Entities\Setting",
    'entityId' => null
   ],
  ],
  'banner-categories' => [
   'name' => 'custom::banner-categories',
   'value' => null,
   'type' => 'treeSelect',
   'columns' => 'col-12 col-md-6',
   'loadOptions' => [
    'apiRoute' => 'apiRoutes.qcommerce.categories',
    'select' => ['label' => 'title', 'id' => 'id'],
   ],
   'props' => [
    'label' => 'icustom::banner-categories',
    'clearable' => true,
    'multiple' => true,
    'value-consists-of' => 'BRANCH_PRIORITY',
    'sort-value-by' => 'ORDER_SELECTED',
    'entity' => "Modules\Setting\Entities\Setting",
    'entityId' => null
   ],
  ],
 ];