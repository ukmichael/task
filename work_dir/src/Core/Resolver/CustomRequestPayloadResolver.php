<?php

declare(strict_types=1);

namespace App\Core\Resolver;

use App\Core\Attribute\CustomRequestPayloadAttribute;
use App\Core\Exception\SerializerException;
use App\Core\Exception\ValidationException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Throwable;

class CustomRequestPayloadResolver implements ValueResolverInterface
{
    private SerializerInterface&NormalizerInterface&DenormalizerInterface $serializer;
    private ValidatorInterface $validator;

    public function __construct(SerializerInterface&NormalizerInterface&DenormalizerInterface $serializer, ValidatorInterface $validator)
    {
        $this->serializer = $serializer;
        $this->validator = $validator;
    }

    /**
     * @return iterable<object>
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        $attributes = $argument->getAttributes(CustomRequestPayloadAttribute::class, ArgumentMetadata::IS_INSTANCEOF);
        if (count($attributes) === 0) {
            return [];
        }

        /** @var CustomRequestPayloadAttribute $attribute */
        $attribute = $attributes[0];
        /** @var string $class */
        $class = $argument->getType();

        try {
            if ($attribute->isJson()) {
                $data = $this->serializer->deserialize(
                    $request->getContent() ?: '{}',
                    $class,
                    JsonEncoder::FORMAT,
                    [
                        AbstractNormalizer::ALLOW_EXTRA_ATTRIBUTES => false,
                        AbstractNormalizer::GROUPS => $attribute->getSerializeGroups(),
                    ]
                );
            } else {
                $data = $this->serializer->denormalize(
                    $request->query->all(),
                    $class,
                    null,
                    [
                        AbstractObjectNormalizer::ALLOW_EXTRA_ATTRIBUTES => false,
                        AbstractObjectNormalizer::GROUPS => $attribute->getSerializeGroups(),
                        AbstractObjectNormalizer::DISABLE_TYPE_ENFORCEMENT => true,
                    ]
                );
            }
        } catch (Throwable $throwable) {
            throw new SerializerException($throwable);
        }

        $validationErrors = $this->validator->validate(
            $data,
            null,
            array_merge($attribute->getValidationGroups(), ['Default'])
        );

        if (count($validationErrors) > 0) {
            throw new ValidationException($validationErrors);
        }

        yield $data;
    }
}
