import React from 'react';
import { View, Image, StyleSheet, Dimensions } from 'react-native';
import { TextAtom } from '../atoms';

interface PersonCardProps {
  person: any;
  onSwipeLeft?: () => void;
  onSwipeRight?: () => void;
}

const { width } = Dimensions.get('window');

export const PersonCard: React.FC<PersonCardProps> = ({
  person,
  onSwipeLeft,
  onSwipeRight
}) => {
  if (!person || !person.pictures || person.pictures.length === 0) {
    return <View style={styles.emptyCard} />;
  }

  const imageUrl = person.pictures[0]?.image_url;

  return (
    <View style={styles.card}>
      <Image 
        source={{ uri: imageUrl }}
        style={styles.image}
        resizeMode="cover"
      />
      <View style={styles.overlay}>
        <View style={styles.infoContainer}>
          <TextAtom 
            text={`${person.name}, ${person.age}`}
            variant="h2"
            color="#FFF"
          />
          <TextAtom 
            text={person.location}
            color="#FFF"
            style={styles.location}
          />
        </View>
      </View>
    </View>
  );
};

const styles = StyleSheet.create({
  card: {
    width: width - 40,
    height: 500,
    borderRadius: 16,
    overflow: 'hidden',
    backgroundColor: '#E8E8E8',
    shadowColor: '#000',
    shadowOffset: {
      width: 0,
      height: 4,
    },
    shadowOpacity: 0.3,
    shadowRadius: 4.65,
    elevation: 8,
  },
  emptyCard: {
    width: width - 40,
    height: 500,
    borderRadius: 16,
    backgroundColor: '#F0F0F0',
  },
  image: {
    width: '100%',
    height: '100%',
  },
  overlay: {
    position: 'absolute',
    bottom: 0,
    left: 0,
    right: 0,
    height: '40%',
    backgroundColor: 'rgba(0, 0, 0, 0.3)',
    justifyContent: 'flex-end',
    paddingHorizontal: 16,
    paddingVertical: 16,
  },
  infoContainer: {
    gap: 4,
  },
  location: {
    fontSize: 14,
    fontWeight: '400',
  },
});
