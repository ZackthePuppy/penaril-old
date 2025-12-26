export default {
    content: [
        "./views/**/*.php",
        "./public_html/**/*.js",
    ],
    theme:{
        extend: {
            colors: {
                primary: "#E4BB5B",
                secondary: "#191919",
                secondaryDark:'#A71419',
                orange: '#DD8E32',
                veryLightGray: '#ACACAC',
                lightGray: '#767F84',
                midGray: '#313131',
                blueishDark: '#282D3B',
                white: '#FFF',
                black: '#000',
            },
            container: {
                center:true,
                padding:"1rem",

                screens: {
                    sm: "576px",
                    md: "768px",
                    lg: "992px",
                    xl: "1200px",
                },
            },
            gridTemplateColumns: {
                // Simple 15 column grid
                '15': 'repeat(15, minmax(0, 1fr))',
            },
            keyframes:{
                'zoom-out':{
                    '0%':{transform:'scale(1.3)'},
                    '100%':{transform:'scale(1)'},
                }
            },
            animation:{
                'zoom-out':'zoom-out 3s ease-out ',
            },
        },
    },

};