<?php

namespace backend\models;

use Yii;

class Noti extends \yii\db\ActiveRecord {

	public function sendMessage($t) {
		$content      = array(
			"en" => $t
		);
		$hashes_array = array();
		array_push($hashes_array, array(
			"id" => "like-button",
			"text" => "Like",
			"icon" => "http://i.imgur.com/N8SN8ZS.png",
			"url" => "https://yoursite.com"
		));
		array_push($hashes_array, array(
			"id" => "like-button-2",
			"text" => "Like2",
			"icon" => "http://i.imgur.com/N8SN8ZS.png",
			"url" => "https://yoursite.com"
		));
		$fields = array(
			'app_id' => "5fd3ac8b-cce1-49e5-85e4-e7978b5475e7",
			'included_segments' => array(
				'All'
			),
			'data' => array(
				"foo" => "bar"
			),
			'contents' => $content,
			'web_buttons' => $hashes_array
		);
		$fields = json_encode($fields);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Content-Type: application/json; charset=utf-8',
			'Authorization: Basic Yzg2NjI2MjQtNGFlNi00MzcxLTlkOWYtMjA0NjhhY2I2YmMx'
		));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_HEADER, FALSE);
		curl_setopt($ch, CURLOPT_POST, TRUE);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
		$response = curl_exec($ch);
		curl_close($ch);
		return $response;
	}

	public function run($t){
		$response = $this->sendMessage($t);
		$return["allresponses"] = $response;
		$not = json_decode($return['allresponses']);
		return  $not->id;

		/*$data = json_decode($response, true);
		$id = $data['id'];
		return $return;*/

	}

}





?>