import React, { useState } from 'react';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { getChatRooms, getChatMessages, sendChatMessage } from '../../services/api';
import { Card, Button, LoadingSpinner } from '../../components/common';
import { MessageSquare, Send, Plus } from 'lucide-react';

const ChatHub: React.FC = () => {
    const [selectedRoomId, setSelectedRoomId] = useState<number | null>(null);
    const [newMessage, setNewMessage] = useState('');
    const queryClient = useQueryClient();

    const { data: rooms, isLoading: loadingRooms } = useQuery({
        queryKey: ['chatRooms'],
        queryFn: getChatRooms
    });

    const { data: messages } = useQuery({
        queryKey: ['chatMessages', selectedRoomId],
        queryFn: () => selectedRoomId ? getChatMessages(selectedRoomId) : Promise.resolve([]),
        enabled: !!selectedRoomId,
        refetchInterval: 5000 // Poll every 5s for now
    });

    const sendMessageMutation = useMutation({
        mutationFn: (data: any) => sendChatMessage(selectedRoomId!, data),
        onSuccess: () => {
            setNewMessage('');
            queryClient.invalidateQueries({ queryKey: ['chatMessages', selectedRoomId] });
            queryClient.invalidateQueries({ queryKey: ['chatRooms'] });
        }
    });

    const handleSend = () => {
        if (!newMessage.trim() || !selectedRoomId) return;
        sendMessageMutation.mutate({
            message: newMessage,
            sender_id: 1, // Mock current user ID
            sender_type: 'Internal'
        });
    };

    if (loadingRooms) return <LoadingSpinner text="Loading chat..." />;

    return (
        <div className="h-[calc(100vh-100px)] flex gap-6">
            {/* Sidebar */}
            <Card className="w-1/4 flex flex-col h-full">
                <div className="p-4 border-b border-gray-100 flex justify-between items-center">
                    <h2 className="font-bold text-lg">Messages</h2>
                    <Button size="sm" variant="ghost" onClick={() => alert('TODO: New Room Modal')}><Plus size={18} /></Button>
                </div>
                <div className="flex-1 overflow-y-auto">
                    {rooms?.map((room: any) => (
                        <div
                            key={room.id}
                            onClick={() => setSelectedRoomId(room.id)}
                            className={`p-4 border-b border-gray-50 cursor-pointer hover:bg-slate-50 transition-colors ${selectedRoomId === room.id ? 'bg-primary-50 border-l-4 border-l-primary-500' : ''}`}
                        >
                            <div className="font-semibold text-slate-900">{room.name}</div>
                            <div className="text-xs text-slate-500 mt-1 flex justify-between">
                                <span>{room.type}</span>
                                <span>{new Date(room.last_activity || room.created_at).toLocaleDateString()}</span>
                            </div>
                        </div>
                    ))}
                    {rooms?.length === 0 && (
                        <div className="p-8 text-center text-gray-400">No conversations yet.</div>
                    )}
                </div>
            </Card>

            {/* Chat Window */}
            <Card className="flex-1 flex flex-col h-full">
                {selectedRoomId ? (
                    <>
                        <div className="p-4 border-b border-gray-100 bg-white">
                            <h3 className="font-bold text-lg">{rooms?.find((r: any) => r.id === selectedRoomId)?.name}</h3>
                        </div>

                        <div className="flex-1 overflow-y-auto p-4 space-y-4 bg-slate-50">
                            {messages?.map((msg: any) => {
                                const isMe = msg.sender_type === 'Internal'; // Assuming Internal means me for now
                                return (
                                    <div key={msg.id} className={`flex ${isMe ? 'justify-end' : 'justify-start'}`}>
                                        <div className={`max-w-[70%] rounded-lg p-3 ${isMe ? 'bg-primary-600 text-white' : 'bg-white border border-gray-200 text-slate-800'}`}>
                                            <p>{msg.message}</p>
                                            <div className={`text-xs mt-1 ${isMe ? 'text-primary-200' : 'text-slate-400'}`}>
                                                {new Date(msg.sent_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                                            </div>
                                        </div>
                                    </div>
                                );
                            })}
                        </div>

                        <div className="p-4 bg-white border-t border-gray-100">
                            <div className="flex gap-2">
                                <input
                                    type="text"
                                    className="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-500"
                                    placeholder="Type a message..."
                                    value={newMessage}
                                    onChange={(e) => setNewMessage(e.target.value)}
                                    onKeyDown={(e) => e.key === 'Enter' && handleSend()}
                                />
                                <Button onClick={handleSend} disabled={!newMessage.trim()}>
                                    <Send size={18} />
                                </Button>
                            </div>
                        </div>
                    </>
                ) : (
                    <div className="flex-1 flex flex-col items-center justify-center text-slate-400">
                        <MessageSquare size={48} className="mb-4 opacity-50" />
                        <p>Select a conversation to start chatting</p>
                    </div>
                )}
            </Card>
        </div>
    );
};

export default ChatHub;
