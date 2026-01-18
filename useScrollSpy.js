import { ref, onMounted, onUnmounted, nextTick, isRef, unref } from 'vue';

/**
 * A composable for tracking which section is currently active in the viewport.
 * @param {Array<{id: string}> | import('vue').Ref<Array<{id: string}>>} sections - The array of sections data, can be a ref.
 * @param {number} topOffset - The offset from the top of the viewport to consider a section active.
 * @returns {{activeSection: import('vue').Ref<string>, setSectionElement: function}}
 */
export function useScrollSpy(sections, topOffset = 120) {
  const activeSection = ref('');
  const sectionElements = [];
  let observer;

  // This function is called by the :ref attribute in the template for each section.
  const setSectionElement = (el) => {
    if (el) {
      sectionElements.push(el);
    }
  };

  onMounted(() => {
    // Ensure we reset the array on re-mounts if the component is kept-alive
    sectionElements.length = 0;

    nextTick(() => {
      const sectionsArray = isRef(sections) ? unref(sections) : sections;
      if (!sectionsArray || sectionsArray.length === 0) return;

      if (sectionElements.length === 0) return;

      observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            activeSection.value = entry.target.id;
          }
        });
      }, {
        // This creates a "detection line" at `topOffset` pixels from the top.
        // A section is "intersecting" when it crosses this line.
        rootMargin: `-${topOffset}px 0px -${window.innerHeight - topOffset - 1}px 0px`,
        threshold: 0
      });

      sectionElements.forEach(el => observer.observe(el));
    });
  });

  onUnmounted(() => {
    if (observer) observer.disconnect();
  });

  return { activeSection, setSectionElement };
}