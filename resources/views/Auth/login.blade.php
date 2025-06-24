@extends('layout.app')
@section('content')
    <style>
        .auth-wrapper .h1,
        .auth-wrapper .h2,
        .auth-wrapper .h3,
        .auth-wrapper .h4,
        .auth-wrapper .h5,
        .auth-wrapper .h6,
        .auth-wrapper h1,
        .auth-wrapper h2,
        .auth-wrapper h3,
        .auth-wrapper h4,
        .auth-wrapper h5,
        .auth-wrapper h6 {
            font-weight: 900 !important;
        }

        ::-webkit-input-placeholder {
            color: #898989;
        }

        :-moz-placeholder {
            color: #898989;
            opacity: 1;
        }

        ::-moz-placeholder {
            color: #898989;
            opacity: 1;
        }

        :-ms-input-placeholder {
            color: #898989;
        }

        ::-ms-input-placeholder {
            color: #898989;
        }

        button {
            border-radius: 0;
        }

        body {
            margin: 0;
            padding: 0;
        }

        .dark__btn--hover {
            -webkit-transition: .3s;
            transition: .3s;
        }

        .dark__btn--hover:hover {
            background-color: #d01123 !important;
        }

        .dark__btn--hover:active {
            background-color: #d01123 !important;
        }

        .dark__btn--hover[disabled]:hover {
            background-color: #3bb497 !important;
        }

        .white--btn--hover {
            -webkit-transition: .3s;
            transition: .3s;
        }

        .white--btn--hover:hover {
            color: #d01123 !important;
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
        }

        .white--btn--hover:active {
            border: 4px solid #f4f8f7 !important;
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
        }

        .social__icons-box {
            width: auto;
            height: auto;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: horizontal;
            -webkit-box-direction: normal;
            -ms-flex-direction: row;
            flex-direction: row;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .social__icons-box-link {
            width: 3.2rem;
            height: 3.2rem;
            border-radius: 100%;
            cursor: pointer;
        }


        .dark__btn--hover {
            -webkit-transition: .3s;
            transition: .3s;
        }

        .dark__btn--hover:hover {
            background-color: #d01123 !important;
        }

        .dark__btn--hover:active {
            background-color: #d01123 !important;
        }

        .dark__btn--hover[disabled]:hover {
            background-color: #d01123 !important;
        }

        @media screen and (max-height:700px) {
            .social__icons-box-link {
                width: 2.7rem;
                height: 2.7rem;
            }
        }

        /* .social__icons-box-link.facebook {
            background: url(./facebook.svg) center center/contain no-repeat;
        } */

        .social__icons-box-link.linkedin {
            background: url(./linkedin.svg) center center/contain no-repeat;
        }

        /* .social__icons-box-link.google {
            background: url(./google.svg) center center/contain no-repeat;
        } */

        .overflow--hidden {
            overflow: hidden;
        }

        button {
            outline: 0;
        }

        button[disabled] {
            opacity: .4;
            cursor: auto;
        }

        app-fb-auth,
        app-g-auth,
        app-ln-auth {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
            width: 3.2rem;
            height: 3.2rem;
            border-radius: 100%;
            margin: 0 1rem 0 0;
            padding: 0;
        }

        .social-login-icon {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
            width: 3.2rem;
            height: 3.2rem;
            border-radius: 100%;
            margin: 0 1rem 0 0;
            padding: 0;
        }

        @media screen and (max-height:700px) {

            app-fb-auth,
            app-g-auth,
            app-ln-auth {
                width: 2.7rem;
                height: 2.7rem;
            }

        }



        @media screen and (max-width:640px) {
            .auth-wrapper[_ngcontent-c3] .figures-wrapper[_ngcontent-c3] {
                display: none;
            }
        }

        *[_ngcontent-c3] {
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
        }

        a[_ngcontent-c3] {
            text-decoration: none;
        }

        .auth-wrapper[_ngcontent-c3] {
            width: 100%;
            height: 100vh;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: horizontal;
            -webkit-box-direction: normal;
            -ms-flex-direction: row;
            flex-direction: row;
            -webkit-box-align: start;
            -ms-flex-align: start;
            align-items: flex-start;
            -webkit-box-pack: justify;
            -ms-flex-pack: justify;
            justify-content: space-between;
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
        }

        .auth-wrapper[_ngcontent-c3] input[_ngcontent-c3] {
            line-height: 50px;
        }

        .auth-wrapper[_ngcontent-c3] .figures-wrapper[_ngcontent-c3] {
            position: absolute;
            width: 100vw;
            height: 100%;
            top: 0;
            overflow: hidden;
        }

        .auth-wrapper[_ngcontent-c3] .figures-wrapper_auth[_ngcontent-c3] {
            right: 0;
        }

        .auth-wrapper[_ngcontent-c3] .figures-wrapper__container[_ngcontent-c3] {
            width: 100%;
            height: 100%;
            position: relative;
        }

        .container-flapper[_ngcontent-c3],
        .image-container[_ngcontent-c3] {
            max-width: 36.25rem;
        }

        @media screen and (max-width:1700px) {

            .container-flapper[_ngcontent-c3],
            .image-container[_ngcontent-c3] {
                max-width: 30rem;
            }
        }

        @media screen and (max-width:1500px) {

            .container-flapper[_ngcontent-c3],
            .image-container[_ngcontent-c3] {
                max-width: 26.875rem;
            }
        }

        @media screen and (max-width:1100px) {

            .container-flapper[_ngcontent-c3],
            .image-container[_ngcontent-c3] {
                max-width: 21.875rem;
            }

            .image-container[_ngcontent-c3] {
                padding: 0 8px;
            }
        }

        @media screen and (max-width:800px) {

            .container-flapper[_ngcontent-c3],
            .image-container[_ngcontent-c3] {
                max-width: 17.1875rem;
            }
        }

        .container-flapper[_ngcontent-c3] {
            width: 100%;
        }

        @media screen and (max-width:640px) {
            .auth-wrapper[_ngcontent-c3] {
                -webkit-box-orient: vertical;
                -webkit-box-direction: normal;
                -ms-flex-direction: column;
                flex-direction: column;
                height: auto;
                display: block;
            }

            .container-flapper[_ngcontent-c3],
            .image-container[_ngcontent-c3] {
                max-width: 100%;
            }

            .container-flapper[_ngcontent-c3] {
                display: none;
            }
        }

        .image-container[_ngcontent-c3] {
            background-image: linear-gradient(253deg, #d01123 0, #d01123 100%);
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            z-index: 20;
            overflow: hidden;
        }

        .image-container_auth[_ngcontent-c3] {
            left: 0;
        }

        @media screen and (max-width:640px) {
            .image-container[_ngcontent-c3] {
                padding: 64px 8px;
                height: auto;
                position: static;
            }

            .image-container_auth[_ngcontent-c3] {
                padding: 112px 8px;
                height: auto;
                position: static;
            }
        }

        .image-container[_ngcontent-c3] .container-wrapper[_ngcontent-c3] {
            width: 100%;
            height: 100%;
            position: relative;
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
            overflow: hidden;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
            background: 0 0;
        }

        .image-container-title[_ngcontent-c3] {
            max-width: 100%;
            color: #fff;
            font-family: "GothamPro Medium", serif;
            font-size: 3rem;
            letter-spacing: 0;
            line-height: 48px;
            margin: 0 0 32px;
            text-align: center;
        }

        @media screen and (max-width:1100px) {
            .image-container-title[_ngcontent-c3] {
                font-size: 2.375rem;
            }
        }

        @media screen and (max-height:700px) {
            .image-container-title[_ngcontent-c3] {
                font-size: 2.125rem;
                margin-bottom: 16px;
            }
        }

        .image-container-text[_ngcontent-c3] {
            width: 100%;
            max-width: 350px;
            color: #fff;
            font-family: GothamPro, serif;
            font-size: 1.375rem;
            letter-spacing: 0;
            line-height: 36px;
            text-align: center;
            margin-bottom: 32px;
        }

        @media screen and (max-width:1100px) {
            .image-container-text[_ngcontent-c3] {
                font-size: 1.125rem;
                max-width: 320px;
            }
        }

        @media screen and (max-width:900px) {
            .image-container-text[_ngcontent-c3] {
                font-size: 1.125rem;
                max-width: 240px;
            }
        }

        @media screen and (max-height:700px) {
            .image-container-text[_ngcontent-c3] {
                font-size: 1.125rem;
                margin-bottom: 24px;
            }
        }

        .image-container-btn[_ngcontent-c3] {
            height: 54px;
            min-width: 223px;
            border: none;
            border-radius: 30px;
            color: #1a1e1d;
            font-family: "GothamPro Medium", serif;
            font-size: .875rem;
            text-align: center;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
            cursor: pointer;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            line-height: 100%;
            -webkit-box-shadow: 0 12px 24px rgba(34, 51, 49, .13);
            box-shadow: 0 12px 24px rgba(34, 51, 49, .13);
            background: #fff;
            width: 40%;
        }

        .login__figure[_ngcontent-c3] {
            position: absolute;
            background-color: rgba(255, 255, 255, .08);
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
        }

        .login__figure.first[_ngcontent-c3] {
            width: 70px;
            height: 140px;
            top: 25%;
            right: 45%;
            -webkit-transform: rotate(-65deg);
            transform: rotate(-65deg);
        }

        .login__figure.second[_ngcontent-c3] {
            width: 250px;
            height: 250px;
            border-radius: 100%;
            top: 13%;
            left: -4%;
        }

        @media screen and (max-width:1100px) {
            .login__figure.second[_ngcontent-c3] {
                width: 3.9375rem;
                height: 3.9375rem;
            }
        }

        .login__figure.third[_ngcontent-c3] {
            width: 0;
            height: 0;
            border-top: 95px solid transparent;
            border-bottom: 78px solid transparent;
            border-left: 180px solid rgba(255, 255, 255, .08);
            bottom: 8%;
            left: 11%;
            background-color: transparent;
            -webkit-transform: rotate(-46deg);
            transform: rotate(-46deg);
        }

        .login__figure.four[_ngcontent-c3] {
            width: 75px;
            height: 150px;
            top: 55%;
            left: -1%;
            -webkit-transform: rotate(-75deg);
            transform: rotate(-75deg);
        }

        .login__figure.five[_ngcontent-c3] {
            width: 250px;
            height: 250px;
            bottom: 17%;
            right: 4%;
            border-radius: 100%;
        }

        @media screen and (max-width:1100px) {
            .login__figure.third[_ngcontent-c3] {
                border-top: 48px solid transparent;
                border-bottom: 39px solid transparent;
                border-left: 90px solid rgba(255, 255, 255, .08);
            }

            .login__figure.five[_ngcontent-c3] {
                width: 63px;
                height: 63px;
                bottom: 15%;
                right: 25%;
            }
        }

        @media screen and (max-height:700px) {
            .login__figure.third[_ngcontent-c3] {
                border-top: 48px solid transparent;
                border-bottom: 39px solid transparent;
                border-left: 90px solid rgba(255, 255, 255, .08);
            }

            .login__figure.five[_ngcontent-c3] {
                width: 63px;
                height: 63px;
                right: 24%;
            }
        }

        .login__figure.six[_ngcontent-c3] {
            width: 0;
            height: 0;
            border-top: 60px solid transparent;
            border-bottom: 70px solid transparent;
            border-left: 160px solid rgba(255, 255, 255, .08);
            top: 9%;
            right: 24%;
            background-color: transparent;
            -webkit-transform: rotate(135deg);
            transform: rotate(135deg);
        }

        @media screen and (max-width:640px) {
            .login__figure.first[_ngcontent-c3] {
                display: none;
            }

            .login__figure.second.registration_second[_ngcontent-c3] {
                top: 23%;
            }

            .login__figure.five[_ngcontent-c3],
            .login__figure.third[_ngcontent-c3] {
                display: none;
            }

            .login__figure.six[_ngcontent-c3] {
                top: 7%;
                right: 0;
            }

            .login__figure.six.registration_six[_ngcontent-c3] {
                top: 23%;
                right: -10%;
            }

            .login__figure.seven[_ngcontent-c3] {
                display: none;
            }
        }

        .login__figure.seven[_ngcontent-c3] {
            width: 140px;
            height: 140px;
            bottom: 4%;
            right: -2.1875rem;
            border-radius: 100%;
        }

        .login__content[_ngcontent-c3] {
            width: 100%;
            height: 100%;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
            padding: 0 8px;
        }

        .login__content-title[_ngcontent-c3] {
            max-width: 100%;
            color: #202121;
            font-family: "GothamPro Medium", serif;
            font-size: 3.5rem;
            letter-spacing: 0;
            line-height: 64px;
            margin: 0 0 16px;
            text-align: center;
        }

        @media screen and (max-width:1500px) {
            .login__content-title[_ngcontent-c3] {
                font-size: 3.25rem;
                line-height: 58px;
            }
        }

        @media screen and (max-width:1100px) {
            .login__content-title[_ngcontent-c3] {
                font-size: 2.875rem;
                line-height: 58px;
            }
        }

        @media screen and (max-width:640px) {
            .login__content[_ngcontent-c3] {
                padding: 128px 16px 64px;
            }

            .login__content-title[_ngcontent-c3] {
                font-size: 2.25rem;
                line-height: 52px;
            }
        }

        @media screen and (max-height:700px) {
            .login__content-title[_ngcontent-c3] {
                font-size: 2.625rem;
                line-height: 52px;
                margin-bottom: 8px;
            }
        }

        .login__content-text[_ngcontent-c3] {
            max-width: 100%;
            color: #555a59;
            font-family: GothamPro, serif;
            font-size: 1.125rem;
            text-align: center;
            letter-spacing: 0;
            margin-bottom: 16px;
        }

        .login__form[_ngcontent-c3] {
            width: 100%;
            max-width: 460px;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: start;
            -ms-flex-pack: start;
            justify-content: flex-start;
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
            margin: 0 auto;
        }

        .login__form-title[_ngcontent-c3] {
            color: #555a59;
            font-family: GothamPro, serif;
            font-size: .6875rem;
            text-transform: uppercase;
            background-color: #fff;
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
            padding: 0 8px;
        }

        .login__form-title-wrapper[_ngcontent-c3] {
            width: 100%;
            height: auto;
            /* background: url(./login_line.svg) center center repeat-x; */
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
            margin-bottom: 8px;
            max-width: 685px;
        }

        .login__form-input[_ngcontent-c3] {
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
            width: 100%;
            height: 48px;
            background: #eef5f3;
            outline: 0;
            border: none;
            font-family: "GothamPro Medium", serif;
            font-size: .875rem;
            border-radius: 20px;
            color: #88908e;
            padding: 0 16px;
            -webkit-transition: background .3s;
            transition: background .3s;
        }

        .login__form-input[_ngcontent-c3]:focus {
            background: #fff;
            border: 1px solid #e1eae7;
        }

        .login__form-btn[_ngcontent-c3] {
            width: 235px;
            height: 54px;
            background-color: #d01123;
            border-radius: 30px;
            outline: 0;
            border: none;
            cursor: pointer;
            -webkit-display: flex;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
            color: #fff;
            font-family: "GothamPro Medium", serif;
            font-size: .875rem;
            line-height: 16px;
            text-align: center;
            margin: 32px 0;
            -webkit-transition: .3s;
            transition: .3s;
        }

        @media screen and (max-height:700px) {
            .login__form-btn[_ngcontent-c3] {
                margin: 1rem 0;
            }
        }

        .page-logo[_ngcontent-c3] {
            position: absolute;
            top: 25px;
            left: 25px;
            width: 300px;
            height: 55px;
            cursor: pointer;
            z-index: 30;
            background-size: 31px;
        }



        .sign__up-pass-wrapper[_ngcontent-c3] {
            position: relative;
        }

        @media screen and (max-width:1050px) {
            .login__form-title-wrapper[_ngcontent-c3] {
                max-width: 460px;
            }

            .sign__up-pass-wrapper[_ngcontent-c3] {
                width: 100%;
                max-width: 460px;
            }
        }

        .sign__up-pass-eye[_ngcontent-c3] {
            position: absolute;
            top: 0;
            bottom: 0;
            margin: 1rem auto;
            right: 16px;
            width: 26px;
            height: 16px;
            cursor: pointer;
            background: url(data:image/svg+xml,%3Csvg xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22 width%3D%2226%22 height%3D%2217%22 viewBox%3D%220 0 26 17%22 style%3D%22opacity%3A .5%22%3E  %3Cpath fill%3D%22%23555a59%22 d%3D%22M25.85 8.55C21.77 3.41 17.38.88 12.8 1 5.42 1.22.34 8.28.13 8.58l-.03.05-.02.03-.03.09-.02.04-.02.08-.01.06v.14l.01.06.02.08.02.04.03.09.02.03.03.05c.21.3 5.29 7.36 12.67 7.58h.34c4.46 0 8.73-2.54 12.71-7.55.1-.13.15-.29.15-.45a.74.74 0 0 0-.15-.45zm-13 7.04C7.11 15.43 2.73 10.48 1.54 9c1.19-1.48 5.57-6.43 11.31-6.59 4-.11 7.89 2.11 11.59 6.59-3.7 4.48-7.58 6.71-11.59 6.59z%22%2F%3E%3Cpath fill%3D%22%23555a59%22 d%3D%22M13 5a4 4 0 1 0 0 8 4 4 0 0 0 0-8zm0 7a3 3 0 0 1-3-3 3 3 0 0 1 3-3 3 3 0 0 1 3 3 3 3 0 0 1-3 3z%22%2F%3E%3C%2Fsvg%3E) center center/contain no-repeat;
            -webkit-transition: background .3s;
            transition: background .3s;
        }

        @media screen and (max-width:950px) {
            .sign__up-pass-eye[_ngcontent-c3] {
                margin: 16px auto;
            }
        }

        .sign__up-pass-eye[_ngcontent-c3]:hover {
            -webkit-transition: background .3s;
            transition: background .3s;
            background: url(data:image/svg+xml,%3Csvg xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22 width%3D%2226%22 height%3D%2217%22 viewBox%3D%220 0 26 17%22%3E%3Cpath fill%3D%22%233BB497%22 d%3D%22M25.85 8.55C21.77 3.41 17.38.88 12.8 1 5.42 1.22.34 8.28.13 8.58l-.03.05-.02.03-.03.09-.02.04-.02.08-.01.06v.14l.01.06.02.08.02.04.03.09.02.03.03.05c.21.3 5.29 7.36 12.67 7.58h.34c4.46 0 8.73-2.54 12.71-7.55.1-.13.15-.29.15-.45a.74.74 0 0 0-.15-.45zm-13 7.04C7.11 15.43 2.73 10.48 1.54 9c1.19-1.48 5.57-6.43 11.31-6.59 4-.11 7.89 2.11 11.59 6.59-3.7 4.48-7.58 6.71-11.59 6.59z%22%2F%3E%3Cpath fill%3D%22%233BB497%22 d%3D%22M13 5a4 4 0 1 0 0 8 4 4 0 0 0 0-8zm0 7a3 3 0 0 1-3-3 3 3 0 0 1 3-3 3 3 0 0 1 3 3 3 3 0 0 1-3 3z%22%2F%3E%3C%2Fsvg%3E) center center/contain no-repeat;
        }

        .auth__form-fieldset-input[_ngcontent-c3] {
            border-radius: 25px;
            width: auto;
            padding: 0;
            margin: 0;
            outline: 0;
            border: none;
            -webkit-transition: border .2s;
            transition: border .2s;
            position: relative;
            margin-bottom: 20px;
        }

        @media screen and (max-width:1050px) {
            .auth__form-fieldset-input[_ngcontent-c3] {
                width: 100%;
                max-width: 460px;
            }
        }

        .auth__form-fieldset-input.with--margin[_ngcontent-c3] {
            margin-bottom: 20px;
        }

        .registration__form[_ngcontent-c3] {
            width: 100%;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: start;
            -ms-flex-pack: start;
            justify-content: flex-start;
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
        }

        @media screen and (max-width:400px) {
            .registration__form[_ngcontent-c3] {
                width: 100%;
            }
        }

        .registration__input[_ngcontent-c3] {
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
            width: 20.875rem;
            max-width: 100%;
            height: 48px;
            background: #eef5f3;
            outline: 0;
            border: none;
            font-family: "GothamPro Medium", serif;
            font-size: .875rem;
            border-radius: 25px;
            color: #88908e;
            padding: 0 24px;
            -webkit-transition: background .3s;
            transition: background .3s;
        }

        .registration__input[_ngcontent-c3]:focus {
            background: #fff;
            border: 1px solid #e1eae7;
        }

        .registration__input.margin_input[_ngcontent-c3] {
            margin-right: 18px;
        }

        .registration__input-box[_ngcontent-c3] {
            width: 100%;
            height: auto;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: horizontal;
            -webkit-box-direction: normal;
            -ms-flex-direction: row;
            flex-direction: row;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
        }

        @media screen and (max-width:1050px) {
            .registration__input[_ngcontent-c3] {
                width: 100%;
                max-width: 460px;
            }

            .registration__input.margin_input[_ngcontent-c3] {
                margin-right: 0;
            }

            .registration__input-box[_ngcontent-c3] {
                -webkit-box-orient: vertical;
                -webkit-box-direction: normal;
                -ms-flex-direction: column;
                flex-direction: column;
                margin-bottom: 0;
            }
        }

        @media screen and (max-width:640px) {
            .registration__content[_ngcontent-c3] {
                padding: 64px 16px;
            }

            .terms[_ngcontent-c3] {
                margin-left: 0;
            }
        }

        #terms[_ngcontent-c3] {
            display: none;
        }

        .terms[_ngcontent-c3] {
            padding-left: 1.75rem;
            position: relative;
            border-radius: 1px;
            min-height: 20px;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
        }

        .terms[_ngcontent-c3]:before {
            background-color: #fff;
            position: absolute;
            top: -1px;
            left: -1px;
            content: '';
            width: 1.25rem;
            height: 1.25rem;
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
            outline: 0;
            border: 1px solid #3bb497;
        }

        .terms__wrapper[_ngcontent-c3] {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: horizontal;
            -webkit-box-direction: normal;
            -ms-flex-direction: row;
            flex-direction: row;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: start;
            -ms-flex-pack: start;
            justify-content: flex-start;
            font-size: .8125rem;
            color: #141716;
            font-family: "GothamPro Medium", serif;
        }

        @media screen and (max-width:640px) {
            .terms__wrapper[_ngcontent-c3] {
                -webkit-box-pack: center;
                -ms-flex-pack: center;
                justify-content: center;
                -webkit-box-align: center;
                -ms-flex-align: center;
                align-items: center;
            }
        }

        .terms__link[_ngcontent-c3] {
            color: #2570BC;
            cursor: pointer;
            outline: 0;
        }

        .animate-text[_ngcontent-c3] {
            position: relative;
            width: 100%;
            height: 240px;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: end;
            -ms-flex-pack: end;
            justify-content: flex-end;
        }

        @media screen and (max-width:640px) {
            .animate-text[_ngcontent-c3] {
                height: auto;
            }
        }

        .container-text__wrapper[_ngcontent-c3] {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: end;
            -ms-flex-pack: end;
            justify-content: flex-end;
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
        }

        @media screen and (max-width:640px) {
            .container-text__wrapper[_ngcontent-c3] {
                position: static;
            }
        }

        .content-wrapper[_ngcontent-c3] {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
        }

        .hidden-element[_ngcontent-c3] {
            display: none;
        }

        .auth__form-fieldset[_ngcontent-c3] {
            width: 100%;
            border: none;
            outline: 0;
            padding: 0;
        }

        /*! CSS Used from: Embedded */
        .fb_reset {
            background: none;
            border: 0;
            border-spacing: 0;
            color: #000;
            cursor: auto;
            direction: ltr;
            font-family: "lucida grande", tahoma, verdana, arial, sans-serif;
            font-size: 11px;
            font-style: normal;
            font-variant: normal;
            font-weight: normal;
            letter-spacing: normal;
            line-height: 1;
            margin: 0;
            overflow: visible;
            padding: 0;
            text-align: left;
            text-decoration: none;
            text-indent: 0;
            text-shadow: none;
            text-transform: none;
            visibility: visible;
            white-space: normal;
            word-spacing: normal;
        }

        .fb_reset>div {
            overflow: hidden;
        }

        /*! CSS Used fontfaces */
        @font-face {
            font-family: GothamPro;
            src: asset(.admin/fonts/GothamPro.woff) format("woff"), url(./GothamPro.eot) format("eot"), url(./GothamPro.ttf) format("truetype"), url(./GothamPro.svg) format("svg");
            font-weight: 400;
            font-style: normal;
        }

        @font-face {

            font-family: 'GothamPro Medium';
            src: asset('admin/fonts/GothamPro-Medium.woff') format('woff2'), asset('admin/fonts/GothamPro-Medium.woff') format('woff2');
        }


        ::-webkit-input-placeholder {
            color: #898989;
        }

        :-moz-placeholder {
            color: #898989;
            opacity: 1;
        }

        ::-moz-placeholder {
            color: #898989;
            opacity: 1;
        }

        :-ms-input-placeholder {
            color: #898989;
        }

        ::-ms-input-placeholder {
            color: #898989;
        }

        /*! CSS Used from: Embedded */
        *[_ngcontent-c3] {
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
        }

        /*! CSS Used from: Embedded */
        .error__text[_ngcontent-c7] {
            color: #848c8a;
            font-family: GothamPro, serif;
            font-size: .8125rem;
            line-height: 16px;
            margin: 0;
            position: absolute;
            bottom: -3px;
            left: 0;
            -webkit-transform: translateY(100%);
            transform: translateY(100%);
        }

        /*! CSS Used fontfaces */
        @font-face {
            font-family: GothamPro;
            src: assets(.admin/fonts/GothamPro.woff) format("woff"), url(./GothamPro.eot) format("eot"), url(./GothamPro.ttf) format("truetype"), url(./GothamPro.svg) format("svg");
            font-weight: 400;
            font-style: normal;
        }

        .login_error {
            color: #848c8a;
            font-family: GothamPro, serif;
            font-size: .8125rem;
            line-height: 16px;
            margin: 0;
            position: absolute;
            bottom: -3px;
            left: 0;
            -webkit-transform: translateY(100%);
            transform: translateY(100%);
        }
    </style>


    <main class="login-form">
        <div class="cotainer">
            <div class="row justify-content-center">


                <section _ngcontent-yxf-c41="" _ngcontent-c3="" appauthanimation=""
                    class="auth-wrapper ng-tns-c41-0 ng-trigger ng-trigger-routerTransition">
                    <section _ngcontent-yxf-c41="" _ngcontent-c3="" class="container-flapper ng-tns-c41-0"></section>
                    <section _ngcontent-yxf-c41="" _ngcontent-c3=""
                        class="image-container image-container_auth ng-tns-c41-0">
                        <section _ngcontent-yxf-c41="" _ngcontent-c3=""
                            class="figures-wrapper figures-wrapper_auth ng-tns-c41-0">
                            <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="figures-wrapper__container ng-tns-c41-0">
                                <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="login__figure first ng-tns-c41-0"></div>
                                <div _ngcontent-yxf-c41="" _ngcontent-c3=""
                                    class="login__figure second registration_second ng-tns-c41-0"></div>
                                <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="login__figure third ng-tns-c41-0"></div>
                                <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="login__figure four ng-tns-c41-0"></div>
                                <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="login__figure five ng-tns-c41-0"></div>
                                <div _ngcontent-yxf-c41="" _ngcontent-c3=""
                                    class="login__figure six registration_six ng-tns-c41-0"></div>
                                <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="login__figure seven ng-tns-c41-0"></div>
                            </div>
                        </section>
                        <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="container-wrapper ng-tns-c41-0">
                            <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="animate-text ng-tns-c41-0">
                                <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="container-text__wrapper ng-tns-c41-0">
                                    <h1 _ngcontent-yxf-c41="" _ngcontent-c3="" class="image-container-title ng-tns-c41-0">
                                        Ciao, sei nuovo qui?</h1>

                                </div>
                            </div>

                    </section><a _ngcontent-yxf-c41="" _ngcontent-c3="" class="ng-tns-c41-0" href="{{ url('/') }}">
                        <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="page-logo page-logo_auth ng-tns-c41-0"><img
                                _ngcontent-yxf-c41="" width="300" src={{asset('cml_logo.png')}}
                                class="ng-tns-c41-0">
                        </div>
                    </a>
                    <section _ngcontent-yxf-c41="" _ngcontent-c3=""
                        class="login__content registration__content ng-tns-c41-0">
                        <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="content-wrapper ng-tns-c41-0">
                            <h1 _ngcontent-yxf-c41="" _ngcontent-c3="" class="login__content-title ng-tns-c41-0">Benvenuto
                                su Paciolo</h1>
                            <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="login__content-text ng-tns-c41-0">Il
                                Gestionale Rivoluzionario per Professionisti, Pmi, Imprese e Forfettari. Accedi alle
                                tantissime funzionalità uniche e innovative.</div>


                            <form _ngcontent-yxf-c41="" novalidate="" _ngcontent-c3=""
                                class="login__form ng-untouched ng-pristine ng-valid ng-tns-c41-0 ng-invalid" method="post"
                                action="{{ route('login.custom') }}">
                                @csrf
                                <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="login__form-title-wrapper ng-tns-c41-0">

                                </div>
                                <fieldset _ngcontent-yxf-c41="" _ngcontent-c3="" class="auth__form-fieldset ng-tns-c41-0">
                                    <fieldset _ngcontent-yxf-c41="" _ngcontent-c3=""
                                        class="auth__form-fieldset-input with--margin ng-tns-c41-0"><input
                                            _ngcontent-yxf-c41="" _ngcontent-c3="" type="text" name="email"
                                            placeholder="Email" value="{{ old('email') }}" formcontrolname="login_email"
                                            class="myinput login__form-input ng-tns-c41-0 ng-untouched ng-pristine ng-invalid">
                                        <p _ngcontent-yxf-c41="" _ngcontent-c7="" class="error__text ng-tns-c41-0"
                                            hidden=""> Email necessaria </p>
                                        @error('email')
                                            <span class="login_error">{{ $message }}</span>
                                        @enderror

                                    </fieldset>





                                    <div _ngcontent-yxf-c41="" _ngcontent-c3=""
                                        class="sign__up-pass-wrapper ng-tns-c41-0">
                                        <fieldset _ngcontent-yxf-c41="" _ngcontent-c3=""
                                            class="auth__form-fieldset-input ng-tns-c41-0 field">
                                            {{-- <label _ngcontent-yxf-c41=""
                                            for="password" class="sr-only ng-tns-c41-0">Password</label> --}}
                                            <input _ngcontent-yxf-c41="" _ngcontent-c3="" type="password" id="password"
                                                name="password" formcontrolname="login_password"
                                                class="myinput login__form-input ng-tns-c41-0 ng-untouched ng-pristine ng-invalid"
                                                placeholder="Password">
                                            <p _ngcontent-yxf-c41="" _ngcontent-c7="" class="error__text ng-tns-c41-0"
                                                hidden=""> Inserisci la password </p>
                                            @error('password')
                                                <span class="login_error">{{ $message }}</span>
                                            @enderror
                                        </fieldset>



                                        <div _ngcontent-yxf-c41="" _ngcontent-c3=""
                                            class="sign__up-pass-eye ng-tns-c41-0"></div>
                                    </div>
                                </fieldset>
                                {{-- <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="terms__wrapper ng-tns-c41-0">
                                <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="ng-tns-c41-0"> Accedendo o
                                    registrandoti dichiari di accettare i <a _ngcontent-yxf-c41="" target="_blank"
                                        _ngcontent-c3="" class="terms__link ng-tns-c41-0" href="terms">termini e le
                                        condizioni</a> e la <a _ngcontent-yxf-c41="" target="_blank" _ngcontent-c3=""
                                        class="terms__link ng-tns-c41-0" href="privacy">privacy policy. </a><br
                                        _ngcontent-yxf-c41="" class="ng-tns-c41-0"></div>
                            </div> --}}
                                <button _ngcontent-yxf-c41="" _ngcontent-c3="" name="login" id="login"
                                    type="submit" class="actions login__form-btn dark__btn--hover ng-tns-c41-0"
                                    disabled="disabled">
                                    Effettua l'accesso </button>
                                <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="terms__wrapper ng-tns-c41-0">
                                    <div _ngcontent-yxf-c41="" _ngcontent-c3="" class="ng-tns-c41-0"><br
                                            _ngcontent-yxf-c41="" class="ng-tns-c41-0"> Resetta la tua password? <a
                                            _ngcontent-yxf-c41="" _ngcontent-c3="" tabindex="0"
                                            class="terms__link ng-tns-c41-0"
                                            href="{{ route('forget.password.get') }}">Resetta</a></div>
                                </div>
                            </form>
                        </div>
                    </section>
                </section>



            </div>
        </div>
    </main>
    {{-- toaster message --}}
    <script>
        @if (Session::has('error'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.error("{{ session('error') }}");
        @endif

        @if (Session::has('success'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.success("{{ session('success') }}");
        @endif
    </script>

    <script>
        $(document).ready(function() {
            $('.myinput').keyup(function() {

                var empty = false;
                $('.myinput').each(function() {
                    if ($(this).val().length == 0) {
                        empty = true;
                    }
                });

                if (empty) {
                    $('.actions').attr('disabled', 'disabled');
                } else {
                    $('.actions').attr('disabled', false);
                }
            });
        });
    </script>
@endsection
