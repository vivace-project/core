Troubleshooting
===============

Removed Elements of a One-to-Many Association Are Not Deleted
-------------------------------------------------------------

When you remove an element from a collection in the form (an image of a
gallery, an item of an order), Doctrine only removes it from the collection.
To delete it from the database, set ``orphanRemoval`` on the association::

    // src/Entity/Gallery.php
    namespace App\Entity;

    use Doctrine\Common\Collections\ArrayCollection;
    use Doctrine\Common\Collections\Collection;
    use Doctrine\ORM\Mapping as ORM;

    #[ORM\Entity]
    class Gallery
    {
        // ...

        #[ORM\OneToMany(targetEntity: GalleryItem::class, mappedBy: 'gallery', cascade: ['persist'], orphanRemoval: true)]
        private Collection $galleryItems;

        public function __construct()
        {
            $this->galleryItems = new ArrayCollection();
        }

        public function addGalleryItem(GalleryItem $item): void
        {
            $item->setGallery($this);
            $this->galleryItems->add($item);
        }

        public function removeGalleryItem(GalleryItem $item): void
        {
            $this->galleryItems->removeElement($item);
        }
    }

``cascade: ['persist']`` saves the elements you add in the form. Without
``'by_reference' => false`` in the form field, the form changes the collection
directly and never calls the adder, so the new elements don't know their
gallery.

The Elements of a Collection Are Not Ordered
--------------------------------------------

Doctrine loads a collection in no particular order. If its elements have a
position (for example with the option ``sortable`` of an inline collection),
order the association by it::

    // src/Entity/Gallery.php
    #[ORM\OneToMany(targetEntity: GalleryItem::class, mappedBy: 'gallery', cascade: ['persist'], orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $galleryItems;
