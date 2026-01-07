<?php

namespace App\Controllers;

use App\Models\ChatRoomModel;
use App\Models\ChatMessageModel;
use CodeIgniter\RESTful\ResourceController;

class PartnerChat extends ResourceController
{
    protected $modelName = 'App\Models\ChatRoomModel';
    protected $format    = 'json';

    public function getRooms()
    {
        // TODO: Filter by current user permissions
        $rooms = $this->model->orderBy('last_activity', 'DESC')->findAll();
        return $this->respond($rooms);
    }

    public function getMessages($roomId = null)
    {
        $since = $this->request->getVar('since');
        $messageModel = new ChatMessageModel();
        
        $query = $messageModel->where('chat_room_id', $roomId);
        if ($since) {
            $query->where('sent_at >', $since);
        }
        $messages = $query->orderBy('sent_at', 'ASC')->findAll();
        return $this->respond($messages);
    }

    public function sendMessage($roomId = null)
    {
        $data = $this->request->getJSON(true);
        $messageModel = new ChatMessageModel();
        
        $data['chat_room_id'] = $roomId;
        $data['sent_at'] = date('Y-m-d H:i:s');
        
        if ($messageModel->insert($data)) {
            // Update room last activity
            $this->model->update($roomId, ['last_activity' => $data['sent_at']]);
            
            return $this->respondCreated(['id' => $messageModel->getInsertID()]);
        }
        return $this->fail($messageModel->errors());
    }
    
    public function createRoom()
    {
         $data = $this->request->getJSON(true);
         if ($this->model->insert($data)) {
             return $this->respondCreated(['id' => $this->model->getInsertID()]);
         }
         return $this->fail($this->model->errors());
    }
}
