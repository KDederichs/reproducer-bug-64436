<?php

namespace App\Controller;

use App\Entity\Bar;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class BarCrudController extends AbstractCrudController
{

    public static function getEntityFqcn(): string
    {
        return Bar::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('baz'),
            TextField::new('denyReason', 'Deny Reason (leave empty for bug)'),
            BooleanField::new('cancelSub', 'Cancel Sub (leave false for bug)'),
        ];
    }
}
