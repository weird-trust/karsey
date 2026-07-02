<?php

Kirby::plugin('karsey/helpers', [
    'fieldMethods' => [
        // Gibt bei Select/Radio/Multiselect das Options-Label statt des Slugs zurück.
        'toDisplay' => function ($field) {
            if ($field->isEmpty()) {
                return '';
            }

            $parent = $field->parent();
            if (!$parent) {
                return $field->value();
            }

            try {
                $blueprint = $parent->blueprint()->field($field->key());
            } catch (\Throwable $e) {
                return $field->value();
            }

            $options = $blueprint['options'] ?? [];
            $value   = $field->value();

            // Assoziativ: [slug => Label]
            if (is_array($options) && array_key_exists($value, $options)) {
                $label = $options[$value];
                return is_array($label) ? ($label['text'] ?? $value) : $label;
            }

            // Liste: [['value' => …, 'text' => …], …]
            foreach ($options as $option) {
                if (is_array($option) && ($option['value'] ?? null) === $value) {
                    return $option['text'] ?? $value;
                }
            }

            return $value;
        },
    ],
]);
