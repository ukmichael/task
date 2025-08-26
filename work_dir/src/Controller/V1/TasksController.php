<?php

declare(strict_types=1);

namespace App\Controller\V1;

use App\Component\Task\Request\CreateRequest;
use App\Component\Task\Request\ListRequest;
use App\Component\Task\Request\UpdateRequest;
use App\Core\Attribute\CustomRequestPayloadAttribute;
use App\Entity\Task;
use App\Repository\TaskRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Throwable;

#[Route('/tasks', name: 'api_v1_tasks')]
class TasksController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly TaskRepository $taskRepository,
        private readonly SerializerInterface $serializer,
    ) {
    }

    #[Route('', name: '_create', methods: ['POST'])]
    public function create(
        #[CustomRequestPayloadAttribute]
        CreateRequest $createRequest,
    ): JsonResponse {
        try {
            $task = new Task(title: $createRequest->title, description: $createRequest->description);

            $this->entityManager->persist($task);
            $this->entityManager->flush();

            return $this->json($task, Response::HTTP_CREATED);
        } catch (Throwable $throwable) {
            return $this->json(['error' => 'Server error.Try again'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('', name: '_list', methods: ['GET'])]
    public function list(
        #[CustomRequestPayloadAttribute(json: false)]
        ListRequest $listRequest,
    ): Response {
        try {
            $queryBuilder = $this->taskRepository->getQueryBuilderForListRequest($listRequest);
            $paginator = new Paginator($queryBuilder);

            /** @var array<Task> $result */
            $result = $paginator->getQuery()->getResult();
        } catch (Throwable $throwable) {
            return new JsonResponse(
                data: ['message' => 'Server error.Try again'],
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        $normalizedResult = $this->serializer->normalize($result);

        return new JsonResponse(data: [
            'meta' => [
                'from' => $listRequest->from,
                'total' => $paginator->count(),
            ],
            'data' => $normalizedResult,
        ]);
    }

    #[Route('/{id}', name: '_read', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function read(int $id): Response
    {
        try {
            $task = $this->taskRepository->find($id);
        } catch (Throwable $throwable) {
            return new JsonResponse(data: ['message' => 'Server error.Try again'], status: Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        if (!$task instanceof Task) {
            throw new NotFoundHttpException('Task not found');
        }

        $normalizedTask = $this->serializer->normalize($task);

        return new JsonResponse(data: $normalizedTask);
    }

    #[Route('/{id}', name: '_read', requirements: ['id' => '\d+'], methods: ['PUT'])]
    public function update(
        int $id,
        #[CustomRequestPayloadAttribute]
        UpdateRequest $updateRequest,
    ): Response {
        try {
            $task = $this->taskRepository->find($id);
            if (!$task instanceof Task) {
                throw new NotFoundHttpException('Task not found');
            }
            $task->setTitle($updateRequest->title ?? $task->getTitle());
            $task->setDescription($updateRequest->description);
            $task->setStatus($updateRequest->status);
            $this->entityManager->flush();
        } catch (Throwable $throwable) {
            return new JsonResponse(data: ['message' => 'Server error.Try again'], status: Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        $normalizedTask = $this->serializer->normalize($task);

        return new JsonResponse(data: $normalizedTask);
    }

    #[Route('/{id}', name: '_remove', requirements: ['id' => '\d+'], methods: ['DELETE'])]
    public function remove(int $id): Response
    {
        try {
            $task = $this->taskRepository->find($id);
        } catch (Throwable $throwable) {
            return new JsonResponse(data: ['message' => 'Server error.Try again'], status: Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        if (!$task instanceof Task) {
            throw new NotFoundHttpException('Task not found');
        }

        $this->entityManager->remove($task);
        $this->entityManager->flush();

        return new JsonResponse(data: ['message' => 'Task successfully removed']);
    }
}
