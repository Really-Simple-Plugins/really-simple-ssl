<?php
/**
 * Handles the API routes for the two-factor authentication onboarding process.
 * This class is responsible for handling the API routes for the two-factor authentication onboarding process.
 * It registers the routes and handles the requests.
 *
 * @package REALLY_SIMPLE_SSL
 * @subpackage Security\WordPress\Two_Fa
 */

namespace RSSSL\Security\WordPress\Two_Fa;
use RSSSL\Security\WordPress\Two_Fa\Controllers\Rsssl_Base_Controller;
use RSSSL\Security\WordPress\Two_Fa\Providers\Rsssl_Provider_Loader;
use RSSSL\Security\WordPress\Two_Fa\Providers\Rsssl_Two_Factor_Provider_Interface;

/**
 * Registers API routes for the application.
 * This class is responsible for registering the API routes for the two-factor authentication onboarding process.
 * It registers the routes and handles the requests.
 *
 * @package REALLY_SIMPLE_SSL
 * @subpackage Security\WordPress\Two_Fa
 */
class Rsssl_Two_Factor_On_Board_Api {

	/**
	 * Registers the base and provider onboarding REST controllers.
	 *
	 * @param string $vendor REST vendor prefix, e.g. 'really-simple-security'.
	 * @param string $version REST API version, e.g. 'v1'.
	 * @param string $feature_version Feature version, e.g. 'v2'.
	 */
	public function __construct( string $vendor, string $version, string $feature_version ) {
        // get the correct loader
        $loader = Rsssl_Provider_Loader::get_loader();

        new Rsssl_Base_Controller( $vendor, $version, $feature_version );

        foreach ( $loader::available_providers() as $provider ) {
            /** @var Rsssl_Two_Factor_Provider_Interface $provider */
            $provider::start_controller( $vendor, $version, $feature_version );
        }
	}
}