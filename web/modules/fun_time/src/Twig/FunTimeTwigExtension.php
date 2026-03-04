<?php

namespace Drupal\fun_time\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class FunTimeTwigExtension extends AbstractExtension {

  public function getFilters() {
    return [
      new TwigFilter('camelcase', [$this, 'camelcaseFilter']),
    ];
  }

  public function camelcaseFilter($string) {
    return str_replace(' ', '', ucwords($string));
  }
}