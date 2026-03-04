<?php

namespace Drupal\fun_time\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

class FunTimeConfigForm extends ConfigFormBase {

  protected function getEditableConfigNames() {
    return ['fun_time.settings'];
  }

  public function getFormId() {
    return 'fun_time_config_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('fun_time.settings');

    $form['title'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Module Title'),
      '#default_value' => $config->get('title'),
    ];

    $form['admin_description'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Admin Description'),
      '#default_value' => $config->get('admin_description'),
    ];

    return parent::buildForm($form, $form_state);
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('fun_time.settings')
      ->set('title', $form_state->getValue('title'))
      ->set('admin_description', $form_state->getValue('admin_description'))
      ->save();
    parent::submitForm($form, $form_state);
  }
}