<?php

namespace app\controllers\api;

use Yii;
use yii\filters\ContentNegotiator;
use yii\web\BadRequestHttpException;
use yii\web\Response;

abstract class BaseApiController extends \yii\rest\Controller
{
    public $enableCsrfValidation = false;

    public function behaviors(): array
    {
        return [
            'contentNegotiator' => [
                'class'   => ContentNegotiator::class,
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
        ];
    }

    public function runAction($id, $params = [])
    {
        try {
            return parent::runAction($id, $params);
        } catch (\DomainException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }
    }

    protected function token(): string
    {
        $t = Yii::$app->request->headers->get('X-Player-Token');
        if (!$t || !preg_match('/^[a-f0-9\-]{20,64}$/i', $t)) {
            throw new BadRequestHttpException('Заголовок X-Player-Token обязателен');
        }
        return $t;
    }

    protected function bodyParams(): array
    {
        $body = Yii::$app->request->getBodyParams();
        return is_array($body) ? $body : [];
    }
}