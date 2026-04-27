class DarkModeSystem{
    settings = {};

    toggleItems = [];
    darkMoodAttributeItems = [];
    currentTheme = null;
    html = document.documentElement;
    static instance;
    constructor(updateSettings = {}) {
        if (DarkModeSystem.instance) return DarkModeSystem.instance;
        DarkModeSystem.instance = this;
        
        // Get settings from WordPress or use defaults
        const defaultSettings = {
            toggleClass : 'modeui-toggle',
            darkMoodAttribute : 'modeui-status',
            storageKey : 'modeui-theme',
            defaultMood : 'auto',
            moodValues : {
                dark: 'dark',
                light: 'light',
                auto: 'auto'
            }
        };
        
        // Use WordPress settings if available, otherwise use defaults
        const wpSettings = typeof darkMoodSettings !== 'undefined' ? darkMoodSettings : {};
        this.settings = { ...defaultSettings, ...wpSettings, ...updateSettings };
        
        window.addEventListener('DOMContentLoaded', this.init.bind(this));
    }

    updateSettings(newSettings) {
        this.settings = { ...this.settings, ...newSettings };
        this.setAllHtmlElements();
        const currentTheme = this.setFirstTheme();
        dispatchEvent(new CustomEvent('modeui:settingsUpdated', { detail: { settings: this.settings, currentTheme } }));
    }

    init() {
        this.setAllHtmlElements();
        this.setFirstTheme();
        this.toggleItems.forEach(item => {
            item.addEventListener('click', () => {
                const newTheme = this.currentTheme === this.settings.moodValues.dark ? this.settings.moodValues.light : this.settings.moodValues.dark;
                this.setTheme(newTheme);
            });
        });
    }

    setAllHtmlElements() {
        this.toggleItems = document.querySelectorAll(`.${this.settings.toggleClass}`);
        this.darkMoodAttributeItems = document.querySelectorAll(`[${this.settings.darkMoodAttribute}]`);
    }

    setFirstTheme(){
        const savedTheme = localStorage.getItem(this.settings.storageKey);
        if (savedTheme && Object.values(this.settings.moodValues).includes(savedTheme)) {
            this.setTheme(savedTheme, false);
            return savedTheme;
        }

        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        let defaultTheme;
        if(this.settings.defaultMood === this.settings.moodValues.auto){
            defaultTheme = prefersDark ? this.settings.moodValues.dark : this.settings.moodValues.light;
        }else{
            defaultTheme = this.settings.defaultMood;
        }
        this.setTheme(defaultTheme, false);
        return defaultTheme;
    }

    setTheme(theme, save = true) {
      this.html.setAttribute('data-theme', theme);
      this.html.setAttribute(this.settings.darkMoodAttribute, theme);
      this.html.classList.remove(`modeui-${this.currentTheme}`, `${this.currentTheme === this.settings.moodValues.dark ? 'dark' : 'light'}`);
      this.html.classList.add(`modeui-${theme}`, `${this.settings.moodValues.dark === theme ? 'dark' : 'light'}`);
      this.darkMoodAttributeItems.forEach(item => item.setAttribute(this.settings.darkMoodAttribute, theme));
      if (save) localStorage.setItem(this.settings.storageKey, theme);
      this.currentTheme = theme;
      dispatchEvent(new CustomEvent('modeui:themeChanged', { detail: theme }));
    }
}
new DarkModeSystem();