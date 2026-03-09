<?php

namespace App\Controller\Admin;

use App\Entity\Commande;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;

class CommandeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Commande::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            DateTimeField::new('createdAt')->hideOnForm(),
            ChoiceField::new('statut')
                ->setChoices([
                    'En attente' => 'pending',
                    'Confirmée' => 'confirmed',
                    'En cuisine' => 'preparing',
                    'Payée' => 'delivered',
                    'Annulée' => 'cancelled',
                ])
                ->renderAsBadges([
                    'pending' => 'warning',
                    'confirmed' => 'primary',
                    'preparing' => 'info',
                    'delivered' => 'success',
                    'cancelled' => 'danger',
                ]),
            TextareaField::new('noteClient')->hideOnIndex(),
        ];
    }
}