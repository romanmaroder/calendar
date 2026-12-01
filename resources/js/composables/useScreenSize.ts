import { useMediaQuery } from '@vueuse/core';

export function useScreenSize() {
    // Tailwind breakpoints: sm: 640px, md: 768px, lg: 1024px, xl: 1280px, 2xl: 1536px
    const isLargeScreen = useMediaQuery('(min-width: 640px)');
    const isMediumScreen = useMediaQuery('(min-width: 768px)');
    const isDesktopScreen = useMediaQuery('(min-width: 1024px)');

    return {
        isLargeScreen,
        isMediumScreen,
        isDesktopScreen,
    };
}
