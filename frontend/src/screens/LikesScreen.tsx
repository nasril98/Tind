import React, { useState } from 'react';
import { View, StyleSheet, SafeAreaView, FlatList, Image, TouchableOpacity, Dimensions } from 'react-native';
import { useRecoilState } from 'recoil';
import { useLikedPeople } from '../hooks/useApi';
import { sessionIdAtom } from '../store/atoms';
import { TextAtom } from '../atoms';

const { width } = Dimensions.get('window');

export const LikesScreen = () => {
  const [sessionId] = useRecoilState(sessionIdAtom);
  const [page, setPage] = useState(1);
  const { data: likedData, isLoading, error } = useLikedPeople(page, 10, sessionId);

  const renderPersonItem = ({ item }: any) => (
    <View style={styles.personItem}>
      <Image
        source={{ uri: item.pictures[0]?.image_url }}
        style={styles.personImage}
        resizeMode="cover"
      />
      <View style={styles.personInfo}>
        <TextAtom 
          text={`${item.name}, ${item.age}`}
          variant="h2"
        />
        <TextAtom 
          text={item.location}
          variant="body"
          color="#666"
        />
        <TextAtom 
          text={`${item.like_count} likes`}
          variant="caption"
          color="#FF6B6B"
          style={styles.likeCount}
        />
      </View>
    </View>
  );

  if (isLoading) {
    return (
      <SafeAreaView style={styles.container}>
        <View style={styles.centerContent}>
          <TextAtom text="Loading..." variant="h2" />
        </View>
      </SafeAreaView>
    );
  }

  if (error) {
    return (
      <SafeAreaView style={styles.container}>
        <View style={styles.centerContent}>
          <TextAtom text="Error loading likes" variant="h2" color="#FF6B6B" />
        </View>
      </SafeAreaView>
    );
  }

  const people = likedData?.data || [];

  if (people.length === 0) {
    return (
      <SafeAreaView style={styles.container}>
        <View style={styles.centerContent}>
          <TextAtom text="No likes yet" variant="h2" />
          <TextAtom 
            text="Start swiping to like people!"
            variant="body"
            color="#999"
            style={styles.emptyMessage}
          />
        </View>
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView style={styles.container}>
      <View style={styles.header}>
        <TextAtom text="❤ My Likes" variant="h1" color="#FF6B6B" />
      </View>
      
      <FlatList
        data={people}
        renderItem={renderPersonItem}
        keyExtractor={(item) => item.id.toString()}
        contentContainerStyle={styles.listContent}
        onEndReached={() => {
          if (likedData?.pagination?.current_page < likedData?.pagination?.last_page) {
            setPage(page + 1);
          }
        }}
        onEndReachedThreshold={0.5}
      />
    </SafeAreaView>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: '#FFF',
  },
  header: {
    paddingHorizontal: 20,
    paddingVertical: 16,
    borderBottomWidth: 1,
    borderBottomColor: '#EEE',
  },
  listContent: {
    paddingHorizontal: 16,
    paddingVertical: 12,
  },
  personItem: {
    flexDirection: 'row',
    marginBottom: 16,
    borderRadius: 12,
    overflow: 'hidden',
    backgroundColor: '#F9F9F9',
    borderWidth: 1,
    borderColor: '#EEE',
  },
  personImage: {
    width: 100,
    height: 140,
  },
  personInfo: {
    flex: 1,
    paddingHorizontal: 12,
    paddingVertical: 12,
    justifyContent: 'space-between',
  },
  likeCount: {
    marginTop: 4,
  },
  centerContent: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
  },
  emptyMessage: {
    marginTop: 8,
    textAlign: 'center',
  },
});
