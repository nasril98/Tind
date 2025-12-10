import { useQuery, useMutation } from '@tanstack/react-query';
import axios from 'axios';

const API_URL = process.env.EXPO_PUBLIC_API_URL || 'http://localhost:8000/api';

const client = axios.create({
  baseURL: API_URL,
});

// Hooks for people
export const usePeople = (page: number = 1, perPage: number = 10) => {
  return useQuery({
    queryKey: ['people', page, perPage],
    queryFn: async () => {
      const { data } = await client.get('/v1/people', {
        params: { page, per_page: perPage }
      });
      return data;
    }
  });
};

export const usePerson = (id: number) => {
  return useQuery({
    queryKey: ['person', id],
    queryFn: async () => {
      const { data } = await client.get(`/v1/people/${id}`);
      return data;
    },
    enabled: !!id,
  });
};

// Hooks for likes
export const useLikeMutation = () => {
  return useMutation({
    mutationFn: async (variables: { person_id: number; session_id?: string }) => {
      const { data } = await client.post('/v1/like', variables);
      return data;
    }
  });
};

export const useDislikeMutation = () => {
  return useMutation({
    mutationFn: async (variables: { person_id: number; session_id?: string }) => {
      const { data } = await client.post('/v1/dislike', variables);
      return data;
    }
  });
};

export const useLikedPeople = (page: number = 1, perPage: number = 10, sessionId?: string) => {
  return useQuery({
    queryKey: ['liked', page, perPage, sessionId],
    queryFn: async () => {
      const params: any = { page, per_page: perPage };
      if (sessionId) {
        params.session_id = sessionId;
      }
      const { data } = await client.get('/v1/liked', { params });
      return data;
    },
    enabled: !!sessionId,
  });
};
