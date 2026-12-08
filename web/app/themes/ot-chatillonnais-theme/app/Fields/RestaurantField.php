<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class RestaurantField extends Field
{
    /**
     * The field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('restaurant_field');

        $fields
            ->setLocation('post_type', '==', 'restaurant');

        $fields
            ->addText('name', [
                'label' => 'Nom',
                'required' => true,
                'tourinsoft_path' => 'SyndicObjectName',
            ])
            ->addTextarea('description', [
                'label' => 'Description',
                'tourinsoft_path' => 'DESCRIPTIFs.0.Descriptioncommerciale',
            ])

            ->addTaxonomy('category', [
                'label' => 'Catégorie',
                'taxonomy' => 'category',
                'field_type' => 'select',
                'save_terms' => 1,
                'tourinsoft_path' => 'RUBRIQUESITE',
            ])

            ->addTrueFalse('isFavorite', [
                'label' => 'Favoris',
                'ui' => true,
            ])

            ->addTaxonomy('equipments', [
                'label' => 'Équipements',
                'taxonomy' => 'equipment',
                'field_type' => 'checkbox',
                'save_terms' => 1,
                'load_terms' => 1,
                'tourinsoft_path' => 'EQUIPEMENTSs',
            ])

            ->addGroup('address', [
                'label' => 'Adresse',
            ])
                ->addText('street', [
                    'label' => 'Adresse',
                    'tourinsoft_path' => 'ADRESSE1',
                ])
                ->addText('postal_code', [
                    'label' => 'Code postal',
                    'tourinsoft_path' => 'CODEPOSTAL',
                ])
                ->addText('city', [
                    'label' => 'Commune',
                    'tourinsoft_path' => 'COMMUNE',
                ])
                ->addText('latitude', [
                    'label' => 'Latitude',
                    'tourinsoft_path' => 'GmapLatitude',
                ])
                ->addText('longitude', [
                    'label' => 'Longitude',
                    'tourinsoft_path' => 'GmapLongitude',
                ])
            ->endGroup()

            ->addTaxonomy('payment_methods', [
                'label' => 'Modes de paiement',
                'taxonomy' => 'payment_method',
                'field_type' => 'checkbox',
                'save_terms' => 1,
                'load_terms' => 1,
                'tourinsoft_path' => 'MODEPAIEMENTs',
            ])

            ->addRepeater('prices', [
                'label' => 'Tarifs',
                'tourinsoft_path' => 'TARIFSs',
            ])
                ->addText('name', [
                    'label' => 'Intitulé',
                    'tourinsoft_path' => 'Intituletarifs.ThesLibelle',
                ])
                ->addText('min_value', [
                    'label' => 'Montant minimum',
                    'tourinsoft_path' => 'MinimumEuro',
                ])
                ->addText('max_value', [
                    'label' => 'Montant maximum',
                    'tourinsoft_path' => 'MaximumEuro',
                ])
            ->endRepeater()

            ->addTaxonomy('labels', [
                'label' => 'Labels',
                'taxonomy' => 'label',
                'field_type' => 'checkbox',
                'save_terms' => 1,
                'load_terms' => 1,
                'tourinsoft_path' => 'LABELSs',
            ])
            ->addTaxonomy('restaurant_type', [
                'label' => 'Type de restauration',
                'taxonomy' => 'restaurant_type',
                'field_type' => 'select',
                'allow_null' => 1,
                'save_terms' => 1,
                'load_terms' => 1,
                'tourinsoft_path' => 'TYPERESTAURATIONs.0.Typederestauration',
            ])
            ->addTaxonomy('restaurant_categories', [
                'label' => 'Catégories de restaurant',
                'taxonomy' => 'restaurant_category',
                'field_type' => 'checkbox',
                'save_terms' => 1,
                'load_terms' => 1,
                'tourinsoft_path' => 'TYPERESTAURATIONs.0.Categoriederestaurant',
            ])
            ->addTaxonomy('culinary_specialties', [
                'label' => 'Spécialités culinaires',
                'taxonomy' => 'culinary_specialty',
                'field_type' => 'checkbox',
                'save_terms' => 1,
                'load_terms' => 1,
                'tourinsoft_path' => 'TYPERESTAURATIONs.0.Specialitesculinaires',
            ])
            ->addTaxonomy('restaurant_rating', [
                'label' => 'Classement',
                'taxonomy' => 'restaurant_rating',
                'field_type' => 'select',
                'allow_null' => 1,
                'save_terms' => 1,
                'load_terms' => 1,
                'tourinsoft_path' => 'CLASSEMENT',
            ])
            ->addTaxonomy('guide_ratings', [
                'label' => 'Classement guides',
                'taxonomy' => 'guide_rating',
                'field_type' => 'checkbox',
                'save_terms' => 1,
                'load_terms' => 1,
                'tourinsoft_path' => 'CLASSEMENTGUIDESs',
            ])
            ->addNumber('covers', [
                'label' => 'Nombre de couverts',
                'tourinsoft_path' => 'NBRECOUVERTS',
            ])
        ;


        return $fields->build();
    }
}
