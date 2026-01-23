<?php

namespace App\Controller;

use App\Entity\Tool;
use App\Repository\ToolRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/tools')]
class ToolController extends AbstractController
{
    private ToolRepository $toolRepository;
    private EntityManagerInterface $em;
    private ValidatorInterface $validator;

    public function __construct(ToolRepository $toolRepository, EntityManagerInterface $em, ValidatorInterface $validator)
    {
        $this->toolRepository = $toolRepository;
        $this->em = $em;
        $this->validator = $validator;
    }


    #[Route('/api/tools', methods: ['GET'])]
    public function index(Request $request, ToolRepository $repo): JsonResponse
    {
        $filters = [
            'department' => $request->query->get('department'),
            'status' => $request->query->get('status'),
            'category' => $request->query->get('category'),
            'min_cost' => $request->query->get('min_cost'),
            'max_cost' => $request->query->get('max_cost'),
        ];

        $page = max(1, (int) $request->query->get('page', 1));
        $limit = min(50, (int) $request->query->get('limit', 10));
        $sort = $request->query->get('sort');
        $order = $request->query->get('order', 'asc');

        $tools = $repo->findFiltered($filters, $limit, $sort, $order);

        $data = array_map(fn($tool) => [
            'id' => $tool->getId(),
            'name' => $tool->getName(),
            'description' => $tool->getDescription(),
            'vendor' => $tool->getVendor(),
            'category' => [
                'id' => $tool->getCategory()?->getId(),
                'name' => $tool->getCategory()?->getName()
            ],
            'monthly_cost' => $tool->getMonthlyCost(),
            'owner_department' => $tool->getOwnerDepartment(),
            'status' => $tool->getStatus(),
            'website_url' => $tool->getWebsiteUrl(),
            'active_users_count' => $tool->getActiveUsersCount(),
            'created_at' => $tool->getCreatedAt()?->format(DATE_ATOM),
        ], $tools);

        return $this->json([
            'data' => $data,
            'total' => $repo->countAll(),
            'filtered' => $repo->countFiltered($filters),
            'filters_applied' => array_filter($filters),
        ]);
    }


    // ----------------------------
    // GET /api/tools/{id}
    // ----------------------------
    #[Route('/{id}', name: 'api_tools_show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $tool = $this->toolRepository->find($id);

        if (!$tool) {
            return $this->json([
                'error' => 'Tool not found',
                'message' => "Tool with ID $id does not exist"
            ], 404);
        }

        return $this->json($this->serializeTool($tool));
    }

    // ----------------------------
    // POST /api/tools
    // ----------------------------
    #[Route('', name: 'api_tools_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $tool = new Tool();
        $tool->setName($data['name'] ?? null);
        $tool->setDescription($data['description'] ?? null);
        $tool->setVendor($data['vendor'] ?? null);
        $tool->setWebsiteUrl($data['website_url'] ?? null);
        $tool->setCategoryId($data['category_id'] ?? null);
        $tool->setMonthlyCost($data['monthly_cost'] ?? 0);
        $tool->setOwnerDepartment($data['owner_department'] ?? null);
        $tool->setStatus($data['status'] ?? 'active');
        $tool->setActiveUsersCount($data['active_users_count'] ?? 0);
        $tool->setCreatedAt(new \DateTime());
        $tool->setUpdatedAt(new \DateTime());

        // Validation
        $errors = $this->validator->validate($tool);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $err) {
                $errorMessages[$err->getPropertyPath()] = $err->getMessage();
            }
            return $this->json(['error' => 'Validation failed', 'details' => $errorMessages], 400);
        }

        $this->em->persist($tool);
        $this->em->flush();

        return $this->json($this->serializeTool($tool), 201);
    }

    // ----------------------------
    // PUT /api/tools/{id}
    // ----------------------------
    #[Route('/{id}', name: 'api_tools_update', methods: ['PUT'])]
    public function update(int $id, Request $request): JsonResponse
    {
        $tool = $this->toolRepository->find($id);

        if (!$tool) {
            return $this->json([
                'error' => 'Tool not found',
                'message' => "Tool with ID $id does not exist"
            ], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['name'])) $tool->setName($data['name']);
        if (isset($data['description'])) $tool->setDescription($data['description']);
        if (isset($data['vendor'])) $tool->setVendor($data['vendor']);
        if (isset($data['website_url'])) $tool->setWebsiteUrl($data['website_url']);
        if (isset($data['category_id'])) $tool->setCategoryId($data['category_id']);
        if (isset($data['monthly_cost'])) $tool->setMonthlyCost($data['monthly_cost']);
        if (isset($data['owner_department'])) $tool->setOwnerDepartment($data['owner_department']);
        if (isset($data['status'])) $tool->setStatus($data['status']);
        if (isset($data['active_users_count'])) $tool->setActiveUsersCount($data['active_users_count']);

        $tool->setUpdatedAt(new \DateTime());

        // Validation
        $errors = $this->validator->validate($tool);
        if (count($errors) > 0) {
            $errorMessages = [];
            foreach ($errors as $err) {
                $errorMessages[$err->getPropertyPath()] = $err->getMessage();
            }
            return $this->json(['error' => 'Validation failed', 'details' => $errorMessages], 400);
        }

        $this->em->flush();

        return $this->json($this->serializeTool($tool));
    }

    // ----------------------------
    // Helper: serialize Tool to array
    // ----------------------------
    private function serializeTool(Tool $tool): array
    {
        return [
            'id' => $tool->getId(),
            'name' => $tool->getName(),
            'description' => $tool->getDescription(),
            'vendor' => $tool->getVendor(),
            'website_url' => $tool->getWebsiteUrl(),
            'category_id' => $tool->getCategoryId(),
            'monthly_cost' => $tool->getMonthlyCost(),
            'active_users_count' => $tool->getActiveUsersCount(),
            'owner_department' => $tool->getOwnerDepartment(),
            'status' => $tool->getStatus(),
            'created_at' => $tool->getCreatedAt()?->format('c'),
            'updated_at' => $tool->getUpdatedAt()?->format('c'),
        ];
    }
}
