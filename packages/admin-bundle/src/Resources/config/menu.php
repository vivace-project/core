<?php

declare(strict_types=1);

/*
 * This file is part of the Vivace project.
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 *
 * ---------------------------------------------------------------
 *
 * Originally part of the Sonata Project package.
 * (c) Thomas Rabaix <thomas.rabaix@sonata-project.org>
 */

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Knp\Menu\MenuItem;
use Vivace\AdminBundle\Menu\Matcher\Voter\ActiveVoter;
use Vivace\AdminBundle\Menu\Matcher\Voter\AdminVoter;
use Vivace\AdminBundle\Menu\MenuBuilder;
use Vivace\AdminBundle\Menu\Provider\GroupMenuProvider;

return static function (ContainerConfigurator $containerConfigurator): void {
    $containerConfigurator->services()

        ->set('vivace.admin.menu_builder', MenuBuilder::class)
            ->args([
                service('vivace.admin.pool'),
                service('knp_menu.factory'),
                service('knp_menu.menu_provider'),
                service('event_dispatcher'),
            ])

        ->set('vivace.admin.sidebar_menu', MenuItem::class)
            ->share(false)
            ->tag('knp_menu.menu', ['alias' => 'vivace_admin_sidebar'])
            ->factory([
                service('vivace.admin.menu_builder'),
                'createSidebarMenu',
            ])

        ->set('vivace.admin.menu.group_provider', GroupMenuProvider::class)
            ->tag('knp_menu.provider')
            ->args([
                service('knp_menu.factory'),
                service('vivace.admin.pool'),
                service('security.authorization_checker'),
            ])

        ->set('vivace.admin.menu.matcher.voter.admin', AdminVoter::class)
            ->tag('knp_menu.voter')
            ->args([
                service('request_stack'),
            ])

        ->set('vivace.admin.menu.matcher.voter.active', ActiveVoter::class)
            ->tag('knp_menu.voter');
};
