Troubleshooting
===============

The String Representation of Objects
------------------------------------

The admin shows your objects as text in many places: in the breadcrumbs, in
the title of the edit page, in flash messages and in the fields of related
objects. It calls the ``__toString()`` method of the object for that. Without
such a method, it shows the class name followed by a number, which is rarely
what you want.

Since PHP 8, ``__toString()`` must return a string. A method that returns a
property that can be ``null`` fails with a ``TypeError``, for example for a
new object whose title is not set yet::

    // src/Entity/Post.php
    namespace App\Entity;

    class Post
    {
        private ?string $title = null;

        public function __toString(): string
        {
            // fails as long as the title is null
            return $this->title;
        }
    }

Return a string in every case::

    // src/Entity/Post.php
    public function __toString(): string
    {
        return $this->title ?? '';
    }

If you can't or don't want to change the model class, override the
``toString()`` method of the admin instead::

    // src/Admin/PostAdmin.php
    namespace App\Admin;

    use App\Entity\Post;
    use Vivace\AdminBundle\Admin\AbstractAdmin;

    /**
     * @extends AbstractAdmin<Post>
     */
    final class PostAdmin extends AbstractAdmin
    {
        public function toString(object $object): string
        {
            return $object->getTitle() ?? 'New post';
        }

        // ...
    }

Long Filter URLs
----------------

The filters of a list are sent as query parameters of a ``GET`` request.
The filter form leaves out every filter whose value is still the default one,
so the URL only contains the filters the user actually set. An admin with a
very large number of filters can still produce URLs that are too long for a
web server or a proxy, which then answers with ``400 Bad Request`` or ``414
URI Too Long``. In that case, reduce the number of filters that can be active
at the same time or raise the limit of the server (for example
``large_client_header_buffers`` in nginx or ``LimitRequestLine`` in Apache).

A New Route Is Missing
----------------------

The admin keeps the routes of each admin in a cache in
``var/cache/<environment>/vivace/admin/``. In debug mode, the cache of an
admin is rebuilt when the file of its admin class or of one of its extensions
changes. Changes elsewhere, for example in a parent class of the admin, in a
trait or in the configuration that adds an extension to an admin, are not
detected. If a route you added does not exist (``vivace:admin:explain`` does
not list it, or generating its URL fails), clear the cache:

.. code-block:: terminal

    $ php bin/console cache:clear
