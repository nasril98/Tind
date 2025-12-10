import React, { useEffect } from 'react';
import { View, StyleSheet, Dimensions, SafeAreaView } from 'react-native';
import { useRecoilState } from 'recoil';
import { PanGestureHandler } from 'react-native-gesture-handler';
import Animated, {
  useAnimatedGestureHandler,
  useAnimatedStyle,
  useSharedValue,
  withSpring,
  interpolate,
  Extrapolate,
} from 'react-native-reanimated';
import { usePeople, useLikeMutation, useDislikeMutation } from '../hooks/useApi';
import { PersonCard } from '../components/PersonCard';
import { Button } from '../components/Button';
import { sessionIdAtom, currentPersonIndexAtom } from '../store/atoms';
import { TextAtom } from '../atoms';

const { width, height } = Dimensions.get('window');

export const HomeScreen = () => {
  const [sessionId] = useRecoilState(sessionIdAtom);
  const [currentIndex, setCurrentIndex] = useRecoilState(currentPersonIndexAtom);
  const { data: peopleData, isLoading, error } = usePeople(1, 10);
  const likeMutation = useLikeMutation();
  const dislikeMutation = useDislikeMutation();

  const translateX = useSharedValue(0);
  const translateY = useSharedValue(0);
  const rotate = useSharedValue(0);

  const gestureHandler = useAnimatedGestureHandler({
    onStart: (_, ctx: any) => {
      ctx.startX = translateX.value;
      ctx.startY = translateY.value;
    },
    onActive: (event, ctx: any) => {
      translateX.value = ctx.startX + event.translationX;
      translateY.value = ctx.startY + event.translationY;
      rotate.value = interpolate(
        translateX.value,
        [-width / 2, width / 2],
        [-30, 30],
        Extrapolate.CLAMP
      );
    },
    onEnd: (event) => {
      const velocityX = event.velocityX;
      if (velocityX > 500 || translateX.value > 100) {
        // Swiped right (like)
        handleLike();
        translateX.value = withSpring(width + 100);
        rotate.value = withSpring(30);
      } else if (velocityX < -500 || translateX.value < -100) {
        // Swiped left (nope)
        handleDislike();
        translateX.value = withSpring(-width - 100);
        rotate.value = withSpring(-30);
      } else {
        // Reset position
        translateX.value = withSpring(0);
        rotate.value = withSpring(0);
      }
    },
  });

  const animatedStyle = useAnimatedStyle(() => {
    return {
      transform: [
        { translateX: translateX.value },
        { translateY: translateY.value },
        { rotate: `${rotate.value}deg` },
      ],
    };
  });

  const handleLike = async () => {
    if (peopleData?.data && currentIndex < peopleData.data.length) {
      const person = peopleData.data[currentIndex];
      await likeMutation.mutateAsync({
        person_id: person.id,
        session_id: sessionId,
      });
      nextPerson();
    }
  };

  const handleDislike = async () => {
    if (peopleData?.data && currentIndex < peopleData.data.length) {
      const person = peopleData.data[currentIndex];
      await dislikeMutation.mutateAsync({
        person_id: person.id,
        session_id: sessionId,
      });
      nextPerson();
    }
  };

  const nextPerson = () => {
    if (peopleData?.data && currentIndex < peopleData.data.length - 1) {
      setCurrentIndex(currentIndex + 1);
      translateX.value = 0;
      translateY.value = 0;
      rotate.value = 0;
    }
  };

  if (isLoading) {
    return (
      <SafeAreaView style={styles.container}>
        <TextAtom text="Loading..." variant="h2" />
      </SafeAreaView>
    );
  }

  if (error) {
    return (
      <SafeAreaView style={styles.container}>
        <TextAtom text="Error loading people" variant="h2" color="#FF6B6B" />
      </SafeAreaView>
    );
  }

  const people = peopleData?.data || [];
  const currentPerson = people[currentIndex];

  if (!currentPerson || people.length === 0) {
    return (
      <SafeAreaView style={styles.container}>
        <TextAtom text="No more people to see" variant="h2" />
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView style={styles.container}>
      <View style={styles.header}>
        <TextAtom text="TindApp" variant="h1" color="#FF6B6B" />
      </View>

      <View style={styles.cardContainer}>
        <PanGestureHandler onGestureEvent={gestureHandler}>
          <Animated.View style={[styles.card, animatedStyle]}>
            <PersonCard person={currentPerson} />
          </Animated.View>
        </PanGestureHandler>
      </View>

      <View style={styles.actionContainer}>
        <Button
          title="✕ Nope"
          onPress={handleDislike}
          variant="outline"
          style={styles.button}
        />
        <Button
          title="❤ Like"
          onPress={handleLike}
          variant="primary"
          style={styles.button}
        />
      </View>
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
    paddingVertical: 10,
    borderBottomWidth: 1,
    borderBottomColor: '#EEE',
  },
  cardContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    paddingHorizontal: 20,
  },
  card: {
    width: '100%',
  },
  actionContainer: {
    flexDirection: 'row',
    justifyContent: 'space-around',
    paddingHorizontal: 20,
    paddingVertical: 20,
    gap: 16,
  },
  button: {
    flex: 1,
  },
});
