=== Wpgenie ===
Contributors:      StarCube
Tags:              block book, aladin, api
Tested up to:      6.8
Stable tag:        0.0.1
License:           GPL-2.0-or-later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html

알라딘 OpenAPI를 이용하여 ISBN 기반 도서 정보를 표시하는 Gutenberg 블록 플러그인입니다.

== Description ==

WPGenie는 온라인 서점 알라딘(OpenAPI)을 활용하여  
도서 정보를 WordPress Gutenberg 블록으로 손쉽게 출력할 수 있는 플러그인입니다.

이 플러그인은 다음과 같은 특징을 가집니다.

* Gutenberg 전용 서버사이드 렌더링 블록
* ISBN 단일 입력 방식 (블록 1개 = 도서 1권)
* 알라딘 OpenAPI 호출 결과를 자체 DB 테이블에 캐시
* 프론트엔드에서는 외부 API 호출 없음
* 관리자 설정 페이지를 통한 API Key 관리
* WordPress 표준 UI 및 코딩 규칙 준수

== Installation ==

1. WordPress 관리자 → 플러그인 → 새로 추가
2. WPGenie 업로드 및 활성화
3. 설정 → WPGenie 메뉴 이동
4. 알라딘 OpenAPI TTBKey 입력 후 저장

== Usage ==

1. 글 또는 페이지 편집 화면에서 Gutenberg 블록 추가
2. "WPGenie 도서 블록" 선택
3. Inspector 패널에서 ISBN13 입력
4. 도서 정보가 자동으로 조회 및 미리보기 표시됨
5. 글을 발행하면 프론트엔드에 도서 정보 출력

※ 다중 ISBN 입력은 지원하지 않으며, 여러 권의 도서를 표시하려면 블록을 여러 개 사용하세요.

== Settings ==

### 설정 페이지 1: 기본 설정

* 알라딘 OpenAPI TTBKey 입력
* 프론트엔드 출력 템플릿 선택 (현재 1종 제공)

### 설정 페이지 2: 도서 데이터

* OpenAPI 호출 결과가 저장된 도서 목록 조회
* 캐시된 데이터 확인용 (조회 전용)

== FAQ ==

= TTBKey가 무엇인가요? =
알라딘 OpenAPI를 사용하기 위해 필요한 개인 API Key입니다.
알라딘 개발자 센터에서 발급받을 수 있습니다.

= TTBKey 오류 메시지가 표시됩니다 =
TTBKey가 유효하지 않거나, API 사용이 제한된 상태일 수 있습니다.
설정 페이지에서 올바른 Key를 입력했는지 확인하세요.

= API 호출 한도를 초과했다는 메시지가 나옵니다 =
알라딘 OpenAPI 쿼터를 초과한 경우입니다.
일정 시간이 지난 후 다시 시도하세요.

= 프론트엔드에서 API를 호출하나요? =
아니요. 모든 API 호출은 관리자 또는 에디터 환경에서만 이루어지며,
프론트엔드에서는 자체 DB 테이블의 캐시 데이터만 사용합니다.

== Screenshots ==

1. Gutenberg 블록 설정 화면
2. 관리자 설정 페이지 (TTBKey 입력)
3. 관리자 도서 데이터 테이블
4. 프론트엔드 도서 출력 예시

== Changelog ==

= 1.0.0 =
* 최초 릴리즈
* ISBN 기반 도서 정보 Gutenberg 블록 제공
* 알라딘 OpenAPI 연동
* 관리자 설정 페이지 및 캐시 테이블 구현

== Upgrade Notice ==

= 1.0.0 =
초기 버전입니다.