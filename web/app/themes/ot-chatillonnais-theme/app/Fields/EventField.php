<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class EventField extends Field
{
    /**
     * The field group.
     */
    public function fields(): array
    {
        $fields = Builder::make('event');

        $fields
            ->setLocation('post_type', '==', 'event');

        $fields
            ->addText('name', [
                'label' => 'Nom',
                'required' => true,
                'tourinsoft_path' => 'NOMMANIFESTATION',
            ])
            ->addTextarea('description', [
                'label' => 'Description',
                'tourinsoft_path' => 'DESCRIPTIFs.0.Descriptifdelamanifestation',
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

            ->addTaxonomy('child_ages', [
                'label' => 'Tranches d\'âge des enfants',
                'taxonomy' => 'child_age',
                'field_type' => 'checkbox',
                'save_terms' => 1,
                'load_terms' => 1,
                'tourinsoft_path' => 'AGEENFANTSs',
            ])
            ->addTrueFalse('pets_allowed', [
                'label' => 'Animaux acceptés',
                'ui' => 1,
                'tourinsoft_path' => 'ANIMAUXACCEPTES',
            ])
            ->addTrueFalse('disabled_access', [
                'label' => 'Accessible aux personnes handicapées',
                'ui' => 1,
                'tourinsoft_path' => 'PERSONNEHANDICAPEEs.0.Personnehandicapee',
            ])

            ->addGallery('photos', [
                'label' => 'Photos',
                'tourinsoft_path' => 'PHOTOSs',
                'tourinsoft_url_path' => 'Photo.Url',
                'tourinsoft_legend_path' => 'Photo.Credit',
                'tourinsoft_description_path' => 'Descriptionphoto',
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

            ->addRepeater('contacts', [
                'label' => 'Moyens de contact',
                'tourinsoft_path' => 'MOYENSDECOMMUNICATIONs',
            ])
                ->addText('type', [
                    'label' => 'Type',
                    'tourinsoft_path' => 'TypedaccesTelecom.ThesLibelle',
                ])
                ->addText('code', [
                    'label' => 'Code',
                    'tourinsoft_path' => 'TypedaccesTelecom.ThesCode',
                ])
                ->addText('value', [
                    'label' => 'Coordonnée',
                    'tourinsoft_path' => 'CoordonneesTelecom',
                ])
            ->endRepeater()

            ->addTaxonomy('equipments', [
                'label' => 'Équipements',
                'taxonomy' => 'equipment',
                'field_type' => 'checkbox',
                'save_terms' => 1,
                'load_terms' => 1,
                'tourinsoft_path' => 'EQUIPEMENTSs',
            ])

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

            ->addTaxonomy('languages', [
                'label' => 'Langues parlées',
                'taxonomy' => 'language',
                'field_type' => 'checkbox',
                'save_terms' => 1,
                'load_terms' => 1,
                'tourinsoft_path' => 'LANGUESPARLEESs',
            ])

            ->addRepeater('opening_periods', [
                'label' => 'Dates',
                'layout' => 'table',
                'tourinsoft_path' => 'CALENDRIERs',
            ])
                ->addDatePicker('start_date', [
                    'label' => 'Début',
                    'display_format' => 'd/m/Y',
                    'return_format' => 'Y-m-d',
                    'tourinsoft_path' => 'Datedebut',
                ])
                ->addDatePicker('end_date', [
                    'label' => 'Fin',
                    'display_format' => 'd/m/Y',
                    'return_format' => 'Y-m-d',
                    'tourinsoft_path' => 'Datefin',
                ])
                ->addTimePicker('opening_time_1', [
                    'label' => 'Ouverture 1',
                    'display_format' => 'H:i',
                    'return_format' => 'H:i',
                    'tourinsoft_path' => 'Heureouvert1',
                ])
                ->addTimePicker('closing_time_1', [
                    'label' => 'Fermeture 1',
                    'display_format' => 'H:i',
                    'return_format' => 'H:i',
                    'tourinsoft_path' => 'Heurefermeture1',
                ])
                ->addTimePicker('opening_time_2', [
                    'label' => 'Ouverture 2',
                    'display_format' => 'H:i',
                    'return_format' => 'H:i',
                    'tourinsoft_path' => 'Heureouvert2',
                ])
                ->addTimePicker('closing_time_2', [
                    'label' => 'Fermeture 2',
                    'display_format' => 'H:i',
                    'return_format' => 'H:i',
                    'tourinsoft_path' => 'Heurefermeture2',
                ])
            ->endRepeater()
        ;

        return $fields->build();
    }
}
