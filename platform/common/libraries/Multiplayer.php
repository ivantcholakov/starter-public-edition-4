<?php defined('BASEPATH') OR exit('No direct script access allowed.');

/**
 * @author Ivan Tcholakov <ivantcholakov@gmail.com>, 2014
 * @license The MIT License, http://opensource.org/licenses/MIT
 */

class Multiplayer extends \Multiplayer\Multiplayer {

    public function __construct($config = []) {

        if (!is_array($config)) {
            $config = [];
        }

        parent::__construct($config);
    }

}
