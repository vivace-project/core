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

namespace Vivace\AdminBundle\Admin\Extension;

use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Vivace\AdminBundle\Admin\AbstractAdminExtension;
use Vivace\AdminBundle\Admin\AdminInterface;
use Vivace\AdminBundle\BCLayer\BCHelper;
use Vivace\AdminBundle\Form\FormMapper;
use Vivace\AdminBundle\Model\LockInterface;

/**
 * @author Emmanuel Vella <vella.emmanuel@gmail.com>
 *
 * @phpstan-extends AbstractAdminExtension<object>
 */
final class LockExtension extends AbstractAdminExtension
{
    private string $fieldName = '_lock_version';

    public function configureFormFields(FormMapper $form): void
    {
        $admin = $form->getAdmin();
        $formBuilder = $form->getFormBuilder();

        $formBuilder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event) use ($admin): void {
            $data = $event->getData();
            $form = $event->getForm();

            if (!\is_object($data) || null !== $form->getParent()) {
                return;
            }

            $modelManager = $admin->getModelManager();

            if (!$modelManager instanceof LockInterface) {
                return;
            }

            if (null === $lockVersion = $modelManager->getLockVersion($data)) {
                return;
            }

            $form->add($this->fieldName, HiddenType::class, [
                'mapped' => false,
                'data' => $lockVersion,
            ]);
        });
    }

    public function preUpdate(AdminInterface $admin, object $object): void
    {
        if (!$admin->hasRequest()) {
            return;
        }

        $data = BCHelper::getFromRequest($admin->getRequest(), $admin->getUniqId());
        if (!\is_array($data)) {
            return;
        }

        if (!isset($data[$this->fieldName])) {
            return;
        }

        $modelManager = $admin->getModelManager();

        if (!$modelManager instanceof LockInterface) {
            return;
        }

        $modelManager->lock($object, (int) $data[$this->fieldName]);
    }
}
