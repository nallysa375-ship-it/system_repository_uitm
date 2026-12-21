<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\View\Helper\FormHelper as CakeFormHelper;

/**
 * FormHelper with Bootstrap 5 styling.
 *
 * $this->Form->control('name') now outputs Bootstrap markup automatically:
 * label.form-label, input.form-control / select.form-select, red
 * .is-invalid border + .invalid-feedback message on validation errors.
 * Teammates get the same look for free in their own forms.
 */
class FormHelper extends CakeFormHelper
{
    /**
     * @param \Cake\View\View $view View
     * @param array<string, mixed> $config Config
     */
    public function __construct(\Cake\View\View $view, array $config = [])
    {
        $config += ['templates' => []];
        $config['templates'] += [
            'inputContainer' => '<div class="mb-3 {{type}}{{required}}">{{content}}{{help}}</div>',
            'inputContainerError' => '<div class="mb-3 {{type}}{{required}} has-error">{{content}}{{error}}{{help}}</div>',
            'label' => '<label class="form-label"{{attrs}}>{{text}}</label>',
            'error' => '<div class="invalid-feedback d-block" id="{{id}}">{{content}}</div>',
            'errorClass' => 'is-invalid',
            'checkboxContainer' => '<div class="form-check mb-3 {{required}}">{{content}}{{help}}</div>',
            'checkboxContainerError' => '<div class="form-check mb-3 {{required}} has-error">{{content}}{{error}}{{help}}</div>',
            'nestingLabel' => '{{hidden}}{{input}}<label class="form-check-label"{{attrs}}>{{text}}</label>',
            'checkboxWrapper' => '<div class="form-check">{{label}}</div>',
            'radioWrapper' => '<div class="form-check form-check-inline">{{label}}</div>',
            'submitContainer' => '<div class="mt-3">{{content}}</div>',
        ];
        parent::__construct($view, $config);
    }

    /**
     * Add the right Bootstrap class to each kind of field.
     *
     * @param string $fieldName Field
     * @param array<string, mixed> $options Options
     * @return array|string
     */
    protected function _getInput(string $fieldName, array $options): array|string
    {
        $class = match (strtolower((string)$options['type'])) {
            'select' => 'form-select',
            'checkbox', 'radio', 'multicheckbox' => 'form-check-input',
            'hidden', 'submit', 'button', 'reset' => null,
            default => 'form-control',
        };
        if ($class !== null) {
            $options = $this->addClass($options, $class);
        }

        return parent::_getInput($fieldName, $options);
    }

    /**
     * {@inheritDoc}
     */
    public function control(string $fieldName, array $options = []): string
    {
        // Optional small grey help text under a field: 'help' => '...'
        $help = $options['help'] ?? null;
        unset($options['help']);
        $options['templateVars']['help'] = $help ? '<div class="form-text">' . h($help) . '</div>' : '';

        return parent::control($fieldName, $options);
    }
}
