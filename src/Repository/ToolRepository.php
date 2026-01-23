<?php

namespace App\Repository;

use App\Entity\Tool;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Tool>
 */
class ToolRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tool::class);
    }

    public function findFiltered(array $filters, int $page, int $limit, ?string $sort, string $order): array
    {
        $qb = $this->createQueryBuilder('t');

        // Filtres combinables
        if (!empty($filters['department'])) {
            $qb->andWhere('t.ownerDepartment = :department')
            ->setParameter('department', $filters['department']);
        }

        if (!empty($filters['status'])) {
            $qb->andWhere('t.status = :status')
            ->setParameter('status', $filters['status']);
        }

        if (!empty($filters['category'])) {
            $qb->andWhere('t.category = :category')
            ->setParameter('category', $filters['category']);
        }

        if (!empty($filters['min_cost'])) {
            $qb->andWhere('t.monthlyCost >= :minCost')
            ->setParameter('minCost', $filters['min_cost']);
        }

        if (!empty($filters['max_cost'])) {
            $qb->andWhere('t.monthlyCost <= :maxCost')
            ->setParameter('maxCost', $filters['max_cost']);
        }

        // Tri sécurisé
        $allowedSorts = ['monthlyCost', 'name', 'createdAt'];
        if ($sort && in_array($sort, $allowedSorts, true)) {
            $qb->orderBy('t.' . $sort, strtoupper($order) === 'DESC' ? 'DESC' : 'ASC');
        }

        // Pagination
        $qb->setFirstResult(($page - 1) * $limit)
        ->setMaxResults($limit);

        return $qb->getQuery()->getResult();
    }

    public function countAll(): int
    {
        return (int) $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countFiltered(array $filters): int
    {
        $qb = $this->createQueryBuilder('t')
            ->select('COUNT(t.id)');

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

}
