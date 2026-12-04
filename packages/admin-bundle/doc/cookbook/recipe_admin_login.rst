Users and Login
===============

VivaceAdminBundle has no user management of its own, and Vivace does not
support SonataUserBundle. Users and the login are a job for Symfony's
security, which needs only a few files. This recipe sets up:

* a user entity and its provider;
* a login form for the admin, in the look of the admin;
* the firewall and the access rules;
* a user menu with a logout link;
* an admin to manage the users.

The User Entity
---------------

The quickest way is the `Symfony MakerBundle`_: ``make:user`` creates the
entity and its repository and configures the user provider:

.. code-block:: terminal

    $ php bin/console make:user

The result looks like this, with an email address as the identifier::

    // src/Entity/User.php
    namespace App\Entity;

    use App\Repository\UserRepository;
    use Doctrine\ORM\Mapping as ORM;
    use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
    use Symfony\Component\Security\Core\User\UserInterface;

    #[ORM\Entity(repositoryClass: UserRepository::class)]
    #[ORM\Table(name: '`user`')]
    class User implements UserInterface, PasswordAuthenticatedUserInterface
    {
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column]
        private ?int $id = null;

        #[ORM\Column(length: 180, unique: true)]
        private ?string $email = null;

        /** @var list<string> */
        #[ORM\Column]
        private array $roles = [];

        #[ORM\Column]
        private ?string $password = null;

        public function getUserIdentifier(): string
        {
            return (string) $this->email;
        }

        public function getRoles(): array
        {
            $roles = $this->roles;
            $roles[] = 'ROLE_USER';

            return array_unique($roles);
        }

        public function __toString(): string
        {
            return (string) $this->email;
        }

        // the other getters and setters
    }

Add the ``__toString()`` method yourself: it gives the user a readable name
in the admin (see :doc:`/reference/troubleshooting`).

The Security Configuration
--------------------------

The firewall uses Symfony's form login. The login page must be reachable
without a login; everything else below ``/admin`` requires ``ROLE_ADMIN``:

.. code-block:: yaml

    # config/packages/security.yaml
    security:
        password_hashers:
            Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface: 'auto'

        providers:
            app_user_provider:
                entity:
                    class: App\Entity\User
                    property: email

        role_hierarchy:
            ROLE_ADMIN: [ROLE_USER]
            ROLE_SUPER_ADMIN: [ROLE_ADMIN]

        firewalls:
            dev:
                pattern: ^/(_profiler(/|$)|(_wdt|assets|build)/)
                security: false
            main:
                lazy: true
                provider: app_user_provider
                form_login:
                    login_path: admin_login
                    check_path: admin_login
                    default_target_path: vivace_admin_dashboard
                    enable_csrf: true
                logout:
                    path: admin_logout
                    target: admin_login

        access_control:
            - { path: ^/admin/login$, roles: PUBLIC_ACCESS }
            - { path: ^/admin, roles: ROLE_ADMIN }

``ROLE_SUPER_ADMIN`` is the role that may perform every action in the admin
(the option ``security.role_super_admin``). To grant other users access to
some admins only, use the role security handler and its roles, see
:doc:`/reference/security`.

The Login Controller
--------------------

The firewall handles the submitted form and the logout; the controller only
renders the form::

    // src/Controller/AdminLoginController.php
    namespace App\Controller;

    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\Component\HttpFoundation\Response;
    use Symfony\Component\Routing\Attribute\Route;
    use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

    final class AdminLoginController extends AbstractController
    {
        #[Route('/admin/login', name: 'admin_login', methods: ['GET', 'POST'])]
        public function login(AuthenticationUtils $authenticationUtils): Response
        {
            if (null !== $this->getUser()) {
                return $this->redirectToRoute('vivace_admin_dashboard');
            }

            return $this->render('security/login.html.twig', [
                'last_username' => $authenticationUtils->getLastUsername(),
                'error' => $authenticationUtils->getLastAuthenticationError(),
            ]);
        }

        #[Route('/admin/logout', name: 'admin_logout', methods: ['GET'])]
        public function logout(): never
        {
            throw new \LogicException('The firewall handles the logout before this method is called.');
        }
    }

The Login Template
------------------

The template extends the admin's layout, leaves out its header and sidebar
and shows the login box of AdminLTE:

.. code-block:: html+twig

    {# templates/security/login.html.twig #}
    {% extends '@VivaceAdmin/standard_layout.html.twig' %}

    {% block vivace_head_title %}Log in - {{ vivace_config.title }}{% endblock %}

    {% block body_attributes %}class="vivace-bc login-page"{% endblock %}

    {% block vivace_header %}{% endblock %}

    {% block vivace_wrapper %}
        <div class="login-box">
            <div class="login-logo">
                <a href="{{ path('vivace_admin_dashboard') }}">{{ vivace_config.title }}</a>
            </div>
            <div class="login-box-body">
                {% if error %}
                    <div class="alert alert-danger">
                        {{ error.messageKey|trans(error.messageData, 'security') }}
                    </div>
                {% endif %}

                <form action="{{ path('admin_login') }}" method="post">
                    <div class="form-group has-feedback">
                        <input type="email" class="form-control" name="_username" value="{{ last_username }}"
                               placeholder="Email" autocomplete="email" required autofocus>
                        <span class="fas fa-envelope form-control-feedback" aria-hidden="true"></span>
                    </div>
                    <div class="form-group has-feedback">
                        <input type="password" class="form-control" name="_password"
                               placeholder="Password" autocomplete="current-password" required>
                        <span class="fas fa-lock form-control-feedback" aria-hidden="true"></span>
                    </div>
                    <input type="hidden" name="_csrf_token" value="{{ csrf_token('authenticate') }}">
                    <button type="submit" class="btn btn-primary btn-block btn-flat">Log in</button>
                </form>
            </div>
        </div>
    {% endblock %}

The names ``_username``, ``_password`` and ``_csrf_token`` and the token id
``authenticate`` are the defaults of Symfony's form login.

.. note::

    ``vivace-project/adminlte-theme-bundle`` has a layout for login pages,
    ``@VivaceAdminlteTheme/security/layout.html.twig``. It shows the logo of
    the theme's configuration; your template only fills the block
    ``login_content`` with the form, in Bootstrap 5 markup:

    .. code-block:: html+twig

        {# templates/security/login.html.twig #}
        {% extends '@VivaceAdminlteTheme/security/layout.html.twig' %}

        {% block title %}Log in{% endblock %}

        {% block login_content %}
            {% if error %}
                <div class="alert alert-danger">{{ error.messageKey|trans(error.messageData, 'security') }}</div>
            {% endif %}

            <form action="{{ path('admin_login') }}" method="post">
                <input type="email" class="form-control mb-3" name="_username" value="{{ last_username }}"
                       placeholder="Email" autocomplete="email" required autofocus>
                <input type="password" class="form-control mb-3" name="_password"
                       placeholder="Password" autocomplete="current-password" required>
                <input type="hidden" name="_csrf_token" value="{{ csrf_token('authenticate') }}">
                <button type="submit" class="btn btn-primary w-100">Log in</button>
            </form>
        {% endblock %}

The User Menu
-------------

The admin shows a user menu in the top bar if the ``user_block`` template has
content; by default it is empty. Write one with a logout link. Its entries are
list items:

.. code-block:: html+twig

    {# templates/admin/user_block.html.twig #}
    <li class="dropdown-header">{{ app.user.userIdentifier }}</li>
    <li>
        <a href="{{ path('admin_logout') }}">
            <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Log out
        </a>
    </li>

.. code-block:: yaml

    # config/packages/vivace_admin.yaml
    vivace_admin:
        templates:
            user_block: admin/user_block.html.twig

With the theme, give the links the Bootstrap 5 class ``dropdown-item``.

An Admin for the Users
----------------------

The users are entities like any other, so an admin manages them. The password
field is not mapped: the admin hashes a new password before it saves the
user, and leaves the password alone if the field is empty::

    // src/Admin/UserAdmin.php
    namespace App\Admin;

    use App\Entity\User;
    use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
    use Symfony\Component\Form\Extension\Core\Type\PasswordType;
    use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\ListMapper;
    use Vivace\AdminBundle\Form\FormMapper;

    /**
     * @extends AbstractAdmin<User>
     */
    final class UserAdmin extends AbstractAdmin
    {
        public function __construct(
            private UserPasswordHasherInterface $passwordHasher,
        ) {
            parent::__construct();
        }

        protected function configureListFields(ListMapper $list): void
        {
            $list
                ->addIdentifier('email')
                ->add('roles');
        }

        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('email')
                ->add('roles', ChoiceType::class, [
                    'choices' => ['Administrator' => 'ROLE_ADMIN', 'Super administrator' => 'ROLE_SUPER_ADMIN'],
                    'multiple' => true,
                    'expanded' => true,
                ])
                ->add('plainPassword', PasswordType::class, [
                    'mapped' => false,
                    'required' => $this->isCurrentRoute('create'),
                    'label' => 'Password',
                ]);
        }

        protected function prePersist(object $object): void
        {
            $this->hashPassword($object);
        }

        protected function preUpdate(object $object): void
        {
            $this->hashPassword($object);
        }

        private function hashPassword(User $user): void
        {
            $plainPassword = $this->getForm()->get('plainPassword')->getData();

            if (null !== $plainPassword && '' !== $plainPassword) {
                $user->setPassword($this->passwordHasher->hashPassword($user, $plainPassword));
            }
        }
    }

Register it like your other admins (see
:doc:`/getting_started/creating_an_admin`). The ``roles`` field writes the
roles the user has besides ``ROLE_USER``, which ``getRoles()`` always adds.

.. _`Symfony MakerBundle`: https://symfony.com/bundles/SymfonyMakerBundle/current/index.html
