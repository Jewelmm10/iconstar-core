<?php
namespace IconstarCore\Admin;

class Menu {
    function __construct() {
        add_action( 'admin_menu', [ $this, 'admin_menu' ] );
    }

    public function admin_menu() {
        add_menu_page(
            'IconStar Core',
            'IconStar Core',
            'manage_options',
            'iconstar-core',
            [ $this, 'admin_page' ],
            'dashicons-admin-generic'
        );
    }

    public function admin_page() {
        echo '<div class="wrap">';
        echo '<h1>IconStar Core Settings</h1>';
        echo '</div>';
    }
}