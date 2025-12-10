import { Href, Link } from 'expo-router';
import { openBrowserAsync, WebBrowserPresentationStyle } from 'expo-web-browser';
import { type ComponentProps } from 'react';

type Props = Omit<ComponentProps<typeof Link>, 'href'> & { href: Href & string };

export function ExternalLink({ href, ...rest }: Props) {
  // Move deprecated `props.pointerEvents` into `style.pointerEvents` when provided.
  // This prevents forwarding `pointerEvents` as a top-level prop which is deprecated.
  const { pointerEvents, style, ...otherProps } = rest as any;

  const mergedStyle = pointerEvents
    ? // preserve existing style(s) and add pointerEvents
      [style, { pointerEvents }]
    : style;

  return (
    <Link
      target="_blank"
      {...otherProps}
      href={href}
      style={mergedStyle}
      onPress={async (event) => {
        if (process.env.EXPO_OS !== 'web') {
          // Prevent the default behavior of linking to the default browser on native.
          event.preventDefault();
          // Open the link in an in-app browser.
          await openBrowserAsync(href, {
            presentationStyle: WebBrowserPresentationStyle.AUTOMATIC,
          });
        }
      }}
    />
  );
}
