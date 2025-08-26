<?php

declare(strict_types=1);

namespace App\Repository;

use App\Component\Task\Request\ListRequest;
use App\Entity\Task;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Task>
 */
class TaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    public function getQueryBuilderForListRequest(ListRequest $request): QueryBuilder
    {
        $qb = $this->createQueryBuilder('t')
            ->setFirstResult($request->from)
            ->setMaxResults($request->limit)
            ->orderBy(sprintf('t.%s', $request->sortBy), $request->sortOrder)
        ;

        return $qb;
    }
}
