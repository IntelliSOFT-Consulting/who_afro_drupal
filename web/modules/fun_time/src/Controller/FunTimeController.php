<?php

namespace Drupal\fun_time\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Session\AccountInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

class FunTimeController extends ControllerBase {

  protected $currentUser;

  public function __construct(AccountInterface $currentUser) {
    $this->currentUser = $currentUser;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('current_user')
    );
  }

  public function home() {
    $config = $this->config('fun_time.settings');
    $title = $config->get('title');
    $description = $config->get('admin_description');
	

    if ($this->currentUser->isAnonymous()) {
      return [
        '#markup' => $this->t("You should login to see creation of the ‘fun_time’ module :)"),
      ];
    }

    $build = [
    '#theme' => 'fun_time_home',
    '#title' => $title,
    '#description' => $description,
    '#attached' => [
      'library' => [
        'fun_time/fun_time_js',
        ],
	  ],
	];



    return $build;
  }
}