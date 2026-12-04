Proxy Query
===========

The list of an admin, its filters, its batch actions and its exports work on a
query object, ``Vivace\AdminORMBundle\Datagrid\ProxyQuery``. It wraps a
Doctrine ``QueryBuilder`` and adds what the admin needs:

* ``getQueryBuilder()`` returns the wrapped ``QueryBuilder``. Use it to add
  conditions and joins. The root alias of an admin's query is ``o``;
* ``setSortBy()`` and ``setSortOrder()`` hold the sorting of the list.
  ``getDoctrineQuery()`` applies it and adds the identifier of the entity as
  last sort criterion, because databases don't guarantee an order otherwise;
* ``setFirstResult()`` and ``setMaxResults()`` hold the page of the list;
* ``execute()`` runs the query and returns a Doctrine ``Paginator``, which
  counts and pages correctly also when the query joins collections;
* ``entityJoin()`` joins a path of associations once and returns its alias, so
  that several filters on the same association share one join;
* ``getUniqueParameterId()`` returns a number for a query parameter that no
  other filter uses;
* ``setHint()`` sets a hint, for example an output walker, on the Doctrine
  query that ``execute()`` runs.

``ProxyQuery`` also passes the methods of the ``QueryBuilder`` through
(``andWhere()``, ``leftJoin()``, ...), but calling them on
``getQueryBuilder()`` keeps your code clear about what it changes.

Customizing the Query of an Admin
---------------------------------

Override ``configureQuery()`` in the admin class to change the query that the
list, the filters and the export start from. For example, to show only the
orders of the current year::

    // src/Admin/OrderAdmin.php
    namespace App\Admin;

    use Vivace\AdminBundle\Admin\AbstractAdmin;
    use Vivace\AdminBundle\Datagrid\ProxyQueryInterface;
    use Vivace\AdminORMBundle\Datagrid\ProxyQuery;

    final class OrderAdmin extends AbstractAdmin
    {
        protected function configureQuery(ProxyQueryInterface $query): ProxyQueryInterface
        {
            \assert($query instanceof ProxyQuery);

            $rootAlias = current($query->getQueryBuilder()->getRootAliases());
            $query->getQueryBuilder()
                ->andWhere(\sprintf('%s.orderDate >= :start', $rootAlias))
                ->setParameter('start', new \DateTimeImmutable('first day of january this year'));

            return $query;
        }
    }

The query of an admin applies to its list, its filters, its batch actions and
its exports, but not to the edit and show pages: they load a single entity by
its identifier.

Using a Proxy Query Directly
----------------------------

You can also build a ``ProxyQuery`` from a ``QueryBuilder`` of your own::

    // src/Service/LatestPosts.php
    use Vivace\AdminORMBundle\Datagrid\ProxyQuery;

    $queryBuilder = $entityManager->createQueryBuilder()
        ->select('p')
        ->from(Post::class, 'p');

    $query = new ProxyQuery($queryBuilder);
    $query->getQueryBuilder()->leftJoin('p.tags', 't');
    $query->setMaxResults(10);

    foreach ($query->execute() as $post) {
        // ...
    }

The paginator that ``execute()`` returns fetches the entities and, for queries
with joins, the identifiers of the page first, so that ``setMaxResults()``
limits the number of entities and not the number of joined rows.
