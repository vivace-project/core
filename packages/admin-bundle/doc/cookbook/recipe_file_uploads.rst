Uploading Files
===============

This recipe adds a file upload to an admin with Doctrine ORM entities: the
form gets a file field, and the admin moves the uploaded file to a directory
and stores its name in the entity. It follows Symfony's article on
`uploading files`_, which is worth reading first.

Vivace has no media bundle; SonataMediaBundle does not work with Vivace.

The Entity
----------

The entity stores the name of the file, not the file itself::

    // src/Entity/Document.php
    namespace App\Entity;

    use Doctrine\ORM\Mapping as ORM;

    #[ORM\Entity]
    class Document
    {
        #[ORM\Id]
        #[ORM\GeneratedValue]
        #[ORM\Column]
        private ?int $id = null;

        #[ORM\Column(length: 255)]
        private string $title = '';

        #[ORM\Column(length: 255, nullable: true)]
        private ?string $filename = null;

        // getters and setters
    }

A Service That Stores the Files
-------------------------------

The upload itself goes into a small service, so other parts of the
application can use it too::

    // src/Service/FileUploader.php
    namespace App\Service;

    use Symfony\Component\DependencyInjection\Attribute\Autowire;
    use Symfony\Component\HttpFoundation\File\UploadedFile;
    use Symfony\Component\String\Slugger\SluggerInterface;

    final class FileUploader
    {
        public function __construct(
            #[Autowire('%kernel.project_dir%/public/uploads/documents')]
            private string $targetDirectory,
            private SluggerInterface $slugger,
        ) {
        }

        public function upload(UploadedFile $file): string
        {
            // never trust the name the browser sends
            $name = $this->slugger->slug(pathinfo($file->getClientOriginalName(), \PATHINFO_FILENAME));
            $filename = \sprintf('%s-%s.%s', $name, uniqid(), $file->guessExtension() ?? 'bin');

            $file->move($this->targetDirectory, $filename);

            return $filename;
        }
    }

The Admin
---------

The form gets a file field that is not mapped to the entity: the entity has
no property for the uploaded file. The admin's hooks ``prePersist()`` and
``preUpdate()`` run before the entity is saved; they read the file from the
form and store it::

    // src/Admin/DocumentAdmin.php
    namespace App\Admin;

    use App\Entity\Document;
    use App\Service\FileUploader;
    use Symfony\Component\Form\Extension\Core\Type\FileType;
    use Symfony\Component\HttpFoundation\File\UploadedFile;
    use Symfony\Component\Validator\Constraints\File;
    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Form\FormMapper;

    /**
     * @extends AbstractAdmin<Document>
     */
    final class DocumentAdmin extends AbstractAdmin
    {
        public function __construct(
            private FileUploader $fileUploader,
        ) {
            parent::__construct();
        }

        protected function configureFormFields(FormMapper $form): void
        {
            $form
                ->add('title')
                ->add('file', FileType::class, [
                    'mapped' => false,
                    // not required, so the file can stay when the document is edited
                    'required' => false,
                    'constraints' => [
                        new File(maxSize: '10M', extensions: ['pdf', 'docx']),
                    ],
                ]);
        }

        protected function prePersist(object $object): void
        {
            $this->storeFile($object);
        }

        protected function preUpdate(object $object): void
        {
            $this->storeFile($object);
        }

        private function storeFile(Document $document): void
        {
            $file = $this->getForm()->get('file')->getData();

            if ($file instanceof UploadedFile) {
                $document->setFilename($this->fileUploader->upload($file));
            }
        }
    }

``getForm()`` returns the form the controller has just submitted, so the
hooks see the uploaded file. The hooks run only for objects saved through
the admin's create and edit pages; see :doc:`/reference/saving_hooks`.

To show the current file in the form, see
:doc:`/cookbook/recipe_image_previews`. Deleting the old file when a new one
replaces it, or when the document is deleted (``preRemove()``), is up to you.

Embedded Admins
---------------

When the admin of the documents is embedded in the form of another admin
with ``AdminType``, its hooks do not run: only the admin of the page saves
its object. The admin of the page then reads the file from the embedded form::

    // src/Admin/ProjectAdmin.php, with the FileUploader injected as in DocumentAdmin
    use App\Entity\Project;
    use Symfony\Component\HttpFoundation\File\UploadedFile;
    use Vivace\AdminBundle\Form\FormMapper;
    use Vivace\AdminBundle\Form\Type\AdminType;

    protected function configureFormFields(FormMapper $form): void
    {
        $form->add('document', AdminType::class, ['delete' => false]);
    }

    protected function prePersist(object $object): void
    {
        $this->storeDocumentFile($object);
    }

    protected function preUpdate(object $object): void
    {
        $this->storeDocumentFile($object);
    }

    private function storeDocumentFile(Project $project): void
    {
        $file = $this->getForm()->get('document')->get('file')->getData();

        if ($file instanceof UploadedFile && null !== $project->getDocument()) {
            $project->getDocument()->setFilename($this->fileUploader->upload($file));
        }
    }

.. _`uploading files`: https://symfony.com/doc/current/controller/upload_file.html
