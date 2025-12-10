import React from 'react';
import { View, Text, StyleSheet } from 'react-native';

interface AtomProps {
  children?: React.ReactNode;
  style?: any;
}

export const Atom: React.FC<AtomProps> = ({ children, style }) => {
  return (
    <View style={[styles.atom, style]}>
      {children}
    </View>
  );
};

interface TextAtomProps {
  text: string;
  variant?: 'h1' | 'h2' | 'body' | 'caption';
  color?: string;
  style?: any;
}

export const TextAtom: React.FC<TextAtomProps> = ({ 
  text, 
  variant = 'body', 
  color = '#000',
  style 
}) => {
  return (
    <Text style={[
      styles.text,
      styles[variant],
      { color },
      style
    ]}>
      {text}
    </Text>
  );
};

const styles = StyleSheet.create({
  atom: {
    flex: 1,
  },
  text: {
    fontFamily: 'System',
  },
  h1: {
    fontSize: 28,
    fontWeight: 'bold',
  },
  h2: {
    fontSize: 20,
    fontWeight: '600',
  },
  body: {
    fontSize: 16,
  },
  caption: {
    fontSize: 12,
    fontWeight: '400',
  },
});
