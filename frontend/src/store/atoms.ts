import { atom } from 'recoil';
import * as SecureStore from 'expo-secure-store';

export const sessionIdAtom = atom({
  key: 'sessionId',
  default: SecureStore.getItemAsync('sessionId').then(id => id || generateSessionId()),
});

export const currentPeopleAtom = atom({
  key: 'currentPeople',
  default: [],
});

export const currentPageAtom = atom({
  key: 'currentPage',
  default: 1,
});

export const likedPeopleAtom = atom({
  key: 'likedPeople',
  default: [],
});

export const currentPersonIndexAtom = atom({
  key: 'currentPersonIndex',
  default: 0,
});

function generateSessionId(): string {
  return `session_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
}
