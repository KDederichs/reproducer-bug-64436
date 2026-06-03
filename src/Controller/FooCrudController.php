<?php

namespace App\Controller;

use App\Entity\Foo;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;

class FooCrudController extends AbstractCrudController
{

    public static function getEntityFqcn(): string
    {
        return Foo::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            CollectionField::new('bars')
                ->setEntryIsComplex()
                ->useEntryCrudForm()
                ->allowDelete()
                ->allowAdd()
                ->renderExpanded(),
        ];
    }
}
