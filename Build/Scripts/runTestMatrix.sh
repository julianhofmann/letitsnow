#!/usr/bin/env bash

#
# Runs the test matrix of the CI locally, one combination after the other, by
# calling runTests.sh. Keep the combinations in sync with .github/workflows/ci.yml.
#
# Each set of installed dependencies needs a fresh ".Build/" directory, so the
# script deletes it before every installation. It ends with the default set of
# runTests.sh (TYPO3 14.3, PHP 8.2, highest dependencies) installed.
#

set -uo pipefail

THIS_SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" >/dev/null && pwd)"
cd "${THIS_SCRIPT_DIR}/../../" || exit 1
ROOT_DIR="${PWD}"
RUN_TESTS="${ROOT_DIR}/Build/Scripts/runTests.sh"
LOG_DIR="${ROOT_DIR}/.cache/test-matrix"

CONTAINER_BIN_OPTION=()
QUICK=0

usage() {
    cat <<EOF
Runs the test matrix of the CI locally by calling runTests.sh.

Usage: $0 [options]

Options:
    -b <docker|podman>
        Container environment, passed on to runTests.sh.

    -q
        Quick run: the functional tests run on SQLite only, not additionally on
        MariaDB, MySQL and PostgreSQL.

    -h
        Show this help.

The output of every step is written to ".cache/test-matrix/".
EOF
}

while getopts ":b:qh" OPT; do
    case ${OPT} in
        b)
            CONTAINER_BIN_OPTION=(-b "${OPTARG}")
            ;;
        q)
            QUICK=1
            ;;
        h)
            usage
            exit 0
            ;;
        *)
            usage >&2
            exit 1
            ;;
    esac
done

rm -rf "${LOG_DIR}"
mkdir -p "${LOG_DIR}"

RESULTS=()
FAILED=0

# Runs one runTests.sh call and records its result.
# Arguments: TYPO3 version, PHP version, further runTests.sh options
step() {
    local TYPO3_VERSION=${1}
    local PHP_VERSION=${2}
    shift 2
    local NAME="TYPO3 ${TYPO3_VERSION}, PHP ${PHP_VERSION}: $*"
    local LOG_FILE
    LOG_FILE="${LOG_DIR}/$(printf '%s' "${TYPO3_VERSION}-${PHP_VERSION}-$*" | tr -c 'A-Za-z0-9.-' '_').log"
    printf '%-70s' "${NAME}"
    if "${RUN_TESTS}" "${CONTAINER_BIN_OPTION[@]}" -t "${TYPO3_VERSION}" -p "${PHP_VERSION}" "$@" </dev/null >"${LOG_FILE}" 2>&1; then
        echo "OK"
        RESULTS+=("OK      ${NAME}")
        return 0
    fi
    echo "FAILED  (${LOG_FILE#"${ROOT_DIR}/"})"
    RESULTS+=("FAILED  ${NAME}")
    FAILED=1
    return 1
}

# Installs a fresh set of dependencies.
# Arguments: TYPO3 version, PHP version, Min|Max
install() {
    rm -rf "${ROOT_DIR}/.Build"
    step "${1}" "${2}" -s "composerUpdate${3}"
}

functionalOnAllDbms() {
    step "${1}" "${2}" -s functional -d sqlite
    if [ ${QUICK} -eq 0 ]; then
        step "${1}" "${2}" -s functional -d mariadb
        step "${1}" "${2}" -s functional -d mysql
        step "${1}" "${2}" -s functional -d postgres
    fi
}

# Checks without TYPO3 or PHP dependencies.
step 14.3 8.2 -n -s lintCss
step 14.3 8.2 -n -s lintJs
step 14.3 8.2 -s shellcheck

if install 13.4 8.2 Min; then
    step 13.4 8.2 -s unit
    step 13.4 8.2 -s functional -d sqlite
fi

if install 13.4 8.2 Max; then
    step 13.4 8.2 -s phpstan
fi

if install 13.4 8.5 Max; then
    step 13.4 8.5 -s unit
    functionalOnAllDbms 13.4 8.5
fi

if install 14.3 8.2 Min; then
    step 14.3 8.2 -s unit
    step 14.3 8.2 -s functional -d sqlite
fi

if install 14.3 8.5 Max; then
    step 14.3 8.5 -s unit
    functionalOnAllDbms 14.3 8.5
fi

# The default set of runTests.sh comes last, so it stays installed afterwards.
if install 14.3 8.2 Max; then
    for PHP_VERSION in 8.2 8.3 8.4 8.5; do
        step 14.3 "${PHP_VERSION}" -s lintPhp
    done
    step 14.3 8.2 -s checkStatic
    step 14.3 8.2 -s phpmd
fi

echo
echo "###########################################################################"
echo "Result of the test matrix"
printf '%s\n' "${RESULTS[@]}"
if [ ${FAILED} -eq 0 ]; then
    echo "SUCCESS"
else
    echo "FAILURE, see the logs in .cache/test-matrix/"
fi
echo "###########################################################################"
exit ${FAILED}
