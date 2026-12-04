Defining the Entities
=====================

The admin works with your Doctrine entities as they are: it needs no base
class, no interface and no mapping of its own. This tutorial maps the entities
with PHP attributes; any mapping driver of Doctrine works.

Author
------

The author is an embeddable, stored in the columns of the post::

    // src/Entity/Author.php
    namespace App\Entity;

    use Doctrine\DBAL\Types\Types;
    use Doctrine\ORM\Mapping as ORM;

    #[ORM\Embeddable]
    class Author
    {
        public function __construct(
            #[ORM\Column(type: Types::STRING)]
            private string $name,
        ) {
        }

        public function getName(): string
        {
            return $this->name;
        }
    }

Post
----

::

    // src/Entity/Post.php
    namespace App\Entity;

    use Doctrine\Common\Collections\ArrayCollection;
    use Doctrine\Common\Collections\Collection;
    use Doctrine\DBAL\Types\Types;
    use Doctrine\ORM\Mapping as ORM;
    use Symfony\Component\Validator\Constraints as Assert;

    #[ORM\Entity]
    class Post
    {
        #[ORM\Id]
        #[ORM\Column(type: Types::INTEGER)]
        #[ORM\GeneratedValue]
        private ?int $id = null;

        #[ORM\Column(type: Types::STRING)]
        #[Assert\NotBlank]
        #[Assert\Length(min: 10, max: 255)]
        private ?string $title = null;

        #[ORM\Column(type: Types::TEXT, nullable: true)]
        private ?string $abstract = null;

        #[ORM\Column(type: Types::TEXT)]
        #[Assert\NotBlank]
        private ?string $content = null;

        #[ORM\Column(type: Types::BOOLEAN)]
        private bool $enabled = false;

        #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
        private \DateTimeImmutable $createdAt;

        /** @var Collection<int, Comment> */
        #[ORM\OneToMany(targetEntity: Comment::class, mappedBy: 'post')]
        private Collection $comments;

        /** @var Collection<int, Tag> */
        #[ORM\ManyToMany(targetEntity: Tag::class, inversedBy: 'posts')]
        private Collection $tags;

        #[ORM\Embedded(class: Author::class)]
        private Author $author;

        public function __construct()
        {
            $this->comments = new ArrayCollection();
            $this->tags = new ArrayCollection();
            $this->createdAt = new \DateTimeImmutable();
            $this->author = new Author('admin');
        }

        public function __toString(): string
        {
            return $this->title ?? '-';
        }

        // getters and setters
    }

Tag
---

::

    // src/Entity/Tag.php
    namespace App\Entity;

    use Doctrine\Common\Collections\ArrayCollection;
    use Doctrine\Common\Collections\Collection;
    use Doctrine\DBAL\Types\Types;
    use Doctrine\ORM\Mapping as ORM;
    use Symfony\Component\Validator\Constraints as Assert;

    #[ORM\Entity]
    class Tag
    {
        #[ORM\Id]
        #[ORM\Column(type: Types::INTEGER)]
        #[ORM\GeneratedValue]
        private ?int $id = null;

        #[ORM\Column(type: Types::STRING)]
        #[Assert\NotBlank]
        private ?string $name = null;

        #[ORM\Column(type: Types::BOOLEAN)]
        private bool $enabled = false;

        /** @var Collection<int, Post> */
        #[ORM\ManyToMany(targetEntity: Post::class, mappedBy: 'tags')]
        private Collection $posts;

        public function __construct()
        {
            $this->posts = new ArrayCollection();
        }

        public function __toString(): string
        {
            return $this->name ?? '-';
        }

        // getters and setters
    }

Comment
-------

::

    // src/Entity/Comment.php
    namespace App\Entity;

    use Doctrine\DBAL\Types\Types;
    use Doctrine\ORM\Mapping as ORM;
    use Symfony\Component\Validator\Constraints as Assert;

    #[ORM\Entity]
    class Comment
    {
        #[ORM\Id]
        #[ORM\Column(type: Types::INTEGER)]
        #[ORM\GeneratedValue]
        private ?int $id = null;

        #[ORM\Column(type: Types::STRING)]
        #[Assert\NotBlank]
        private ?string $name = null;

        #[ORM\Column(type: Types::STRING)]
        #[Assert\NotBlank]
        #[Assert\Email]
        private ?string $email = null;

        #[ORM\Column(type: Types::STRING, nullable: true)]
        private ?string $url = null;

        #[ORM\Column(type: Types::TEXT)]
        #[Assert\NotBlank]
        private ?string $message = null;

        #[ORM\ManyToOne(targetEntity: Post::class, inversedBy: 'comments')]
        private ?Post $post = null;

        public function __toString(): string
        {
            return $this->name ?? '-';
        }

        // getters and setters
    }

The admin shows related entities by their ``__toString()`` method, in lists,
select boxes and titles, so give every entity one.

Add the getters and setters yourself, or let MakerBundle generate them with
``php bin/console make:entity --regenerate``.

Identifiers That Are Objects
----------------------------

An identifier can be an object, for example a UUID of Symfony's Uid
component::

    // src/Entity/Comment.php
    use Symfony\Bridge\Doctrine\Types\UuidType;
    use Symfony\Component\Uid\Uuid;

    #[ORM\Id]
    #[ORM\Column(type: UuidType::NAME, unique: true)]
    #[ORM\GeneratedValue(strategy: 'CUSTOM')]
    #[ORM\CustomIdGenerator(class: 'doctrine.uuid_generator')]
    private ?Uuid $id = null;

The admin needs the identifier as a string, in URLs for example. For an object,
it uses the ``toString()`` or ``__toString()`` method of the object. Composite
identifiers are joined with ``~``.

Creating the Database
---------------------

Create the tables with a migration:

.. code-block:: terminal

    $ php bin/console make:migration
    $ php bin/console doctrine:migrations:migrate

Next, have a look at :doc:`the routes </tutorial/creating_your_first_admin_class/defining_routing>`
of the admin.
