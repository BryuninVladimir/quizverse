<?php

namespace app\controllers;

use app\models\QuizRoom;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class RoomController extends Controller
{
    public function actionView(string $code): string
    {
        $code = strtoupper($code);
        $room = QuizRoom::find()->where(['code' => $code])->with('quiz')->one();

        if (!$room || $room->expires_at < time()) {
            throw new NotFoundHttpException('Комната не найдена или истекла');
        }

        return $this->render('view', ['room' => $room]);
    }
}
